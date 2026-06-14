<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db.php';

$showAll = isset($_SESSION['admin_id']) && (($_GET['all'] ?? '') === '1');
$where = $showAll ? ['1 = 1'] : ['p.stock > 0'];

$category = isset($_GET['category']) ? $conn->real_escape_string(trim($_GET['category'])) : '';
$search   = isset($_GET['search'])   ? $conn->real_escape_string(trim($_GET['search']))   : '';
$featured = isset($_GET['featured']) ? (int)$_GET['featured'] : 0;
$min      = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max      = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
$sort     = isset($_GET['sort'])     ? $_GET['sort'] : 'newest';
$limit    = isset($_GET['limit'])    ? max(1, min(100, (int)$_GET['limit'])) : 12;
$page     = isset($_GET['page'])     ? max(1, (int)$_GET['page']) : 1;
$offset   = ($page - 1) * $limit;

if ($category) $where[] = "c.slug = '$category'";
if ($search)   $where[] = "(p.title LIKE '%$search%' OR p.author LIKE '%$search%')";
if ($featured) $where[] = "p.featured = 1";
if ($min > 0)  $where[] = "p.price >= $min";
if ($max > 0)  $where[] = "p.price <= $max";

$whereStr = implode(' AND ', $where);

switch ($sort) {
    case 'price_asc':
        $orderBy = 'p.price ASC';
        break;
    case 'price_desc':
        $orderBy = 'p.price DESC';
        break;
    case 'title_asc':
        $orderBy = 'p.title ASC';
        break;
    default:
        $orderBy = 'p.created_at DESC';
}

$totalRes = $conn->query("SELECT COUNT(*) as cnt FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereStr");
$total    = $totalRes->fetch_assoc()['cnt'];
$totalPages = ceil($total / $limit);

$result = $conn->query("SELECT p.*, c.name as category_name, c.slug as category_slug
                         FROM products p
                         LEFT JOIN categories c ON p.category_id = c.id
                         WHERE $whereStr
                         ORDER BY $orderBy
                         LIMIT $limit OFFSET $offset");

$products = [];
while ($row = $result->fetch_assoc()) {
    $discount = ($row['original_price'] > 0)
        ? round((($row['original_price'] - $row['price']) / $row['original_price']) * 100)
        : 0;
    $products[] = [
        'id'            => (int)$row['id'],
        'category_id'   => $row['category_id'] !== null ? (int)$row['category_id'] : null,
        'title'         => $row['title'],
        'author'        => $row['author'],
        'description'   => $row['description'],
        'price'         => (float)$row['price'],
        'original_price'=> (float)$row['original_price'],
        'discount'      => $discount,
        'image'         => $row['image'],
        'stock'         => (int)$row['stock'],
        'featured'      => (bool)$row['featured'],
        'category_name' => $row['category_name'],
        'category_slug' => $row['category_slug'],
    ];
}

echo json_encode([
    'success'     => true,
    'data'        => $products,
    'total'       => (int)$total,
    'total_pages' => (int)$totalPages,
    'page'        => $page
]);
