<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}

$emailSafe = $conn->real_escape_string($email);
$result    = $conn->query("SELECT * FROM users WHERE email = '$emailSafe'");

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        // Merge guest cart into user cart
        $sid = $conn->real_escape_string(session_id());
        $uid = (int)$user['id'];
        $guestCart = $conn->query("SELECT * FROM cart WHERE session_id = '$sid'");
        while ($item = $guestCart->fetch_assoc()) {
            $pid = (int)$item['product_id'];
            $qty = (int)$item['quantity'];
            $exists = $conn->query("SELECT id FROM cart WHERE user_id = $uid AND product_id = $pid");
            if ($exists->num_rows > 0) {
                $conn->query("UPDATE cart SET quantity = quantity + $qty WHERE user_id = $uid AND product_id = $pid");
            } else {
                $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($uid, $pid, $qty)");
            }
        }
        $conn->query("DELETE FROM cart WHERE session_id = '$sid'");

        echo json_encode([
            'success'   => true,
            'message'   => 'Login successful!',
            'user_name' => $user['name'],
            'user_id'   => $user['id']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
}
