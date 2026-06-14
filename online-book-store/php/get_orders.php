<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$result = $conn->query("SELECT o.*, u.name as user_name, u.email as user_email
                         FROM orders o
                         LEFT JOIN users u ON o.user_id = u.id
                         ORDER BY o.created_at DESC");
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
echo json_encode(['success' => true, 'data' => $orders]);
