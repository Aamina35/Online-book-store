<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { echo json_encode(['success' => false, 'message' => 'Invalid product.']); exit; }

$current = $conn->query("SELECT image FROM products WHERE id = $id")->fetch_assoc();
$conn->query("DELETE FROM products WHERE id = $id");
if ($current && !empty($current['image'])) {
    $path = __DIR__ . '/../uploads/' . basename($current['image']);
    if (is_file($path)) {
        unlink($path);
    }
}
echo json_encode(['success' => true]);
