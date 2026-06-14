<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$title          = $conn->real_escape_string(trim($_POST['title'] ?? ''));
$author         = $conn->real_escape_string(trim($_POST['author'] ?? ''));
$description    = $conn->real_escape_string(trim($_POST['description'] ?? ''));
$price          = (float)($_POST['price'] ?? 0);
$original_price = (float)($_POST['original_price'] ?? 0);
$category_id    = (int)($_POST['category_id'] ?? 0);
$stock          = (int)($_POST['stock'] ?? 0);
$featured       = isset($_POST['featured']) ? 1 : 0;
$categorySql    = $category_id > 0 ? (string)$category_id : 'NULL';

if (empty($title))  { echo json_encode(['success' => false, 'message' => 'Title is required.']); exit; }
if ($price <= 0)    { echo json_encode(['success' => false, 'message' => 'Price must be greater than 0.']); exit; }
if (empty($_FILES['image']['name'])) { echo json_encode(['success' => false, 'message' => 'Book cover image is required.']); exit; }

$allowed = ['jpg','jpeg','png','gif','webp'];
$ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) { echo json_encode(['success' => false, 'message' => 'Invalid image format.']); exit; }
if ($_FILES['image']['size'] > 2 * 1024 * 1024) { echo json_encode(['success' => false, 'message' => 'Image must be under 2MB.']); exit; }

$image = uniqid('book_') . '.' . $ext;
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image)) {
    echo json_encode(['success' => false, 'message' => 'Could not upload image.']);
    exit;
}

$conn->query("INSERT INTO products (category_id, title, author, description, price, original_price, image, stock, featured)
              VALUES ($categorySql, '$title', '$author', '$description', $price, $original_price, '$image', $stock, $featured)");

echo json_encode(['success' => true, 'message' => 'Product added successfully!']);
