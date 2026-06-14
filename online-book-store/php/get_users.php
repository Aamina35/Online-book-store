<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$result = $conn->query("SELECT u.id, u.name, u.email, u.phone, u.created_at, COUNT(o.id) as order_count
                         FROM users u LEFT JOIN orders o ON o.user_id = u.id
                         GROUP BY u.id ORDER BY u.created_at DESC");
$users = [];
while ($row = $result->fetch_assoc()) $users[] = $row;

echo json_encode(['success' => true, 'data' => $users]);
