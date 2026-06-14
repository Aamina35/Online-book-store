<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (strlen($name) < 2) {
    echo json_encode(['success' => false, 'message' => 'Name must be at least 2 characters.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
    exit;
}
if ($password !== $confirm) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
    exit;
}

$emailSafe = $conn->real_escape_string($email);
$check = $conn->query("SELECT id FROM users WHERE email = '$emailSafe'");
if ($check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already registered. Please login.']);
    exit;
}

$nameSafe  = $conn->real_escape_string($name);
$phoneSafe = $conn->real_escape_string($phone);
$hash      = password_hash($password, PASSWORD_BCRYPT);

$conn->query("INSERT INTO users (name, email, phone, password) VALUES ('$nameSafe', '$emailSafe', '$phoneSafe', '$hash')");

echo json_encode(['success' => true, 'message' => 'Account created successfully! Please login.']);
