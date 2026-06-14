<?php
header('Content-Type: application/json');
require_once 'db.php';

$cart_id = (int)($_POST['cart_id'] ?? 0);

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $uid");
    $tot = $conn->query("SELECT SUM(c.quantity * p.price) as s FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $uid")->fetch_assoc();
    $cnt = $conn->query("SELECT SUM(quantity) as t FROM cart WHERE user_id = $uid")->fetch_assoc();
} else {
    $sid = $conn->real_escape_string(session_id());
    $conn->query("DELETE FROM cart WHERE id = $cart_id AND session_id = '$sid'");
    $tot = $conn->query("SELECT SUM(c.quantity * p.price) as s FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = '$sid'")->fetch_assoc();
    $cnt = $conn->query("SELECT SUM(quantity) as t FROM cart WHERE session_id = '$sid'")->fetch_assoc();
}

echo json_encode([
    'success'    => true,
    'subtotal'   => round($tot['s'] ?? 0, 2),
    'cart_count' => (int)($cnt['t'] ?? 0)
]);
