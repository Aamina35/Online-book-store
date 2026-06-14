<?php
header('Content-Type: application/json');
require_once 'db.php';

if (isset($_SESSION['admin_id'])) {
    echo json_encode(['logged_in' => true, 'admin_name' => $_SESSION['admin_name']]);
} else {
    echo json_encode(['logged_in' => false]);
}
