<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$orders   = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$users    = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$revenue  = $conn->query("SELECT SUM(total_amount) as s FROM orders WHERE status != 'cancelled'")->fetch_assoc()['s'] ?? 0;
$contacts = $conn->query("SELECT COUNT(*) as c FROM contacts WHERE status = 'new'")->fetch_assoc()['c'];

$recentOrders = $conn->query("SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$ordersArr = [];
while ($r = $recentOrders->fetch_assoc()) $ordersArr[] = $r;

echo json_encode([
    'success'       => true,
    'products'      => (int)$products,
    'orders'        => (int)$orders,
    'users'         => (int)$users,
    'revenue'       => round($revenue, 2),
    'new_contacts'  => (int)$contacts,
    'recent_orders' => $ordersArr
]);
