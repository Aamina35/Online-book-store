<?php
header('Content-Type: application/json');
require_once 'db.php';
unset($_SESSION['admin_id'], $_SESSION['admin_name']);
echo json_encode(['success' => true]);
