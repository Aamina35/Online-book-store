<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to place an order.']); exit;
}

$address = $conn->real_escape_string(trim($_POST['address'] ?? ''));
$city    = $conn->real_escape_string(trim($_POST['city'] ?? ''));
$state   = $conn->real_escape_string(trim($_POST['state'] ?? ''));
$pincode = $conn->real_escape_string(trim($_POST['pincode'] ?? ''));

if (empty($address) || empty($city) || empty($pincode)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']); exit;
}

$uid      = (int)$_SESSION['user_id'];
$shipping = "$address, $city, $state - $pincode";

// Get cart
$cart = $conn->query("SELECT c.*, p.price, p.stock, p.title FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $uid");
if ($cart->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty.']); exit;
}

$subtotal = 0;
$items    = [];
while ($row = $cart->fetch_assoc()) {
    if ((int)$row['quantity'] > (int)$row['stock']) {
        echo json_encode(['success' => false, 'message' => $row['title'] . ' has only ' . (int)$row['stock'] . ' item(s) available.']);
        exit;
    }
    $subtotal += $row['price'] * $row['quantity'];
    $items[]   = $row;
}

$total = round($subtotal * 1.05, 2);
$shippingSafe = $conn->real_escape_string($shipping);

$conn->begin_transaction();

$conn->query("INSERT INTO orders (user_id, total_amount, shipping_address) VALUES ($uid, $total, '$shippingSafe')");
$order_id = $conn->insert_id;

foreach ($items as $item) {
    $pid = (int)$item['product_id'];
    $qty = (int)$item['quantity'];
    $prc = (float)$item['price'];
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $pid, $qty, $prc)");
    $conn->query("UPDATE products SET stock = stock - $qty WHERE id = $pid AND stock >= $qty");
    if ($conn->affected_rows !== 1) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Stock changed while placing the order. Please review your cart.']);
        exit;
    }
}

$conn->query("DELETE FROM cart WHERE user_id = $uid");
$conn->commit();

echo json_encode(['success' => true, 'order_id' => $order_id, 'message' => "Order #$order_id placed successfully!"]);
