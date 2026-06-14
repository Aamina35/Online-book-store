<?php
header('Content-Type: application/json');
require_once 'db.php';

unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);

echo json_encode(['success' => true]);
