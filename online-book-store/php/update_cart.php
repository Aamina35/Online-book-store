<?php
header('Content-Type: application/json');
require_once 'db.php';

$cart_id  = (int)($_POST['cart_id'] ?? 0);
$quantity = max(1, (int)($_POST['quantity'] ?? 1));

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $stockRow = $conn->query("SELECT p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = $cart_id AND c.user_id = $uid")->fetch_assoc();
    if (!$stockRow) { echo json_encode(['success' => false, 'message' => 'Cart item not found.']); exit; }
    if ($quantity > (int)$stockRow['stock']) { echo json_encode(['success' => false, 'message' => 'Only ' . (int)$stockRow['stock'] . ' item(s) available.']); exit; }
    $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $uid");
} else {
    $sid = $conn->real_escape_string(session_id());
    $stockRow = $conn->query("SELECT p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = $cart_id AND c.session_id = '$sid'")->fetch_assoc();
    if (!$stockRow) { echo json_encode(['success' => false, 'message' => 'Cart item not found.']); exit; }
    if ($quantity > (int)$stockRow['stock']) { echo json_encode(['success' => false, 'message' => 'Only ' . (int)$stockRow['stock'] . ' item(s) available.']); exit; }
    $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND session_id = '$sid'");
}

// Recalculate totals
$item = $conn->query("SELECT c.quantity, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = $cart_id")->fetch_assoc();
$item_total = $item ? round($item['price'] * $item['quantity'], 2) : 0;

// Cart subtotal
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $tot = $conn->query("SELECT SUM(c.quantity * p.price) as s FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $uid")->fetch_assoc();
    $cnt = $conn->query("SELECT SUM(quantity) as t FROM cart WHERE user_id = $uid")->fetch_assoc();
} else {
    $sid = $conn->real_escape_string(session_id());
    $tot = $conn->query("SELECT SUM(c.quantity * p.price) as s FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = '$sid'")->fetch_assoc();
    $cnt = $conn->query("SELECT SUM(quantity) as t FROM cart WHERE session_id = '$sid'")->fetch_assoc();
}

echo json_encode([
    'success'    => true,
    'item_total' => $item_total,
    'subtotal'   => round($tot['s'] ?? 0, 2),
    'cart_count' => (int)($cnt['t'] ?? 0)
]);
