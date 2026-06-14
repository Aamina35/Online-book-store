<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'list') {
    $result = $conn->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id ORDER BY c.name");
    $cats = [];
    while ($r = $result->fetch_assoc()) $cats[] = $r;
    echo json_encode(['success' => true, 'data' => $cats]);

} elseif ($action === 'add') {
    $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
    if (empty($name)) { echo json_encode(['success' => false, 'message' => 'Name required.']); exit; }
    $check = $conn->query("SELECT id FROM categories WHERE slug = '$slug'");
    if ($check->num_rows > 0) { echo json_encode(['success' => false, 'message' => 'Category already exists.']); exit; }
    $conn->query("INSERT INTO categories (name, slug) VALUES ('$name', '$slug')");
    echo json_encode(['success' => true, 'message' => 'Category added!']);

} elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $conn->query("DELETE FROM categories WHERE id = $id");
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
