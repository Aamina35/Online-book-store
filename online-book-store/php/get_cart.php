<?php
header('Content-Type: application/json');
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    $uid    = (int)$_SESSION['user_id'];
    $result = $conn->query("SELECT c.id, c.quantity, p.id as product_id, p.title, p.author, p.price, p.image
                             FROM cart c
                             JOIN products p ON c.product_id = p.id
                             WHERE c.user_id = $uid");
} else {
    $sid    = $conn->real_escape_string(session_id());
    $result = $conn->query("SELECT c.id, c.quantity, p.id as product_id, p.title, p.author, p.price, p.image
                             FROM cart c
                             JOIN products p ON c.product_id = p.id
                             WHERE c.session_id = '$sid'");
}

$items    = [];
$subtotal = 0;
while ($row = $result->fetch_assoc()) {
    $subtotal += $row['price'] * $row['quantity'];
    $items[] = [
        'id'         => (int)$row['id'],
        'product_id' => (int)$row['product_id'],
        'title'      => $row['title'],
        'author'     => $row['author'],
        'price'      => (float)$row['price'],
        'quantity'   => (int)$row['quantity'],
        'image'      => $row['image']
    ];
}

echo json_encode([
    'success'      => true,
    'data'         => $items,
    'subtotal'     => round($subtotal, 2),
    'cart_count'   => array_sum(array_column($items, 'quantity')),
    'is_logged_in' => isset($_SESSION['user_id'])
]);
