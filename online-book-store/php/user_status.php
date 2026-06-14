<?php
header('Content-Type: application/json');
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'logged_in' => true,
        'user_name' => $_SESSION['user_name'],
        'user_id'   => $_SESSION['user_id']
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
