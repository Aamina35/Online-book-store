<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$order_id = (int)($_POST['order_id'] ?? 0);
$status   = trim($_POST['status'] ?? '');
$allowed  = ['pending','processing','shipped','delivered','cancelled'];

if (!in_array($status, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']); exit;
}

$conn->query("UPDATE orders SET status = '$status' WHERE id = $order_id");
echo json_encode(['success' => true]);
