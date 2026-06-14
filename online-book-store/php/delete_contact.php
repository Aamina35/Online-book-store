<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$id = (int)($_POST['id'] ?? 0);
$conn->query("DELETE FROM contacts WHERE id = $id");
echo json_encode(['success' => true]);
