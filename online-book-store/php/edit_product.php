<?php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$id             = (int)($_POST['id'] ?? 0);
$title          = $conn->real_escape_string(trim($_POST['title'] ?? ''));
$author         = $conn->real_escape_string(trim($_POST['author'] ?? ''));
$description    = $conn->real_escape_string(trim($_POST['description'] ?? ''));
$price          = (float)($_POST['price'] ?? 0);
$original_price = (float)($_POST['original_price'] ?? 0);
$category_id    = (int)($_POST['category_id'] ?? 0);
$stock          = (int)($_POST['stock'] ?? 0);
$featured       = isset($_POST['featured']) ? 1 : 0;
$categorySql    = $category_id > 0 ? (string)$category_id : 'NULL';

if ($id <= 0)      { echo json_encode(['success' => false, 'message' => 'Invalid product.']); exit; }
if (empty($title)) { echo json_encode(['success' => false, 'message' => 'Title is required.']); exit; }
if ($price <= 0)   { echo json_encode(['success' => false, 'message' => 'Price must be greater than 0.']); exit; }

// Get current image
$current = $conn->query("SELECT image FROM products WHERE id = $id")->fetch_assoc();
if (!$current) { echo json_encode(['success' => false, 'message' => 'Product not found.']); exit; }
$image   = $current['image'];

if (!empty($_FILES['image']['name'])) {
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
}

$conn->query("UPDATE products SET
    category_id = $categorySql, title = '$title', author = '$author',
    description = '$description', price = $price, original_price = $original_price,
    image = '$image', stock = $stock, featured = $featured
    WHERE id = $id");

echo json_encode(['success' => true, 'message' => 'Product updated successfully!']);
