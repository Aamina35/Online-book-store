<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$conn->query("UPDATE contacts SET status = 'read' WHERE status = 'new'");

$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}

echo json_encode(['success' => true, 'data' => $contacts]);
