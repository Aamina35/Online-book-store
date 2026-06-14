<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db.php';

$result = $conn->query("SELECT c.*, COUNT(p.id) as product_count
                         FROM categories c
                         LEFT JOIN products p ON p.category_id = c.id AND p.stock > 0
                         GROUP BY c.id
                         ORDER BY c.name");

$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = [
        'id'            => (int)$row['id'],
        'name'          => $row['name'],
        'slug'          => $row['slug'],
        'product_count' => (int)$row['product_count']
    ];
}

echo json_encode(['success' => true, 'data' => $categories]);
