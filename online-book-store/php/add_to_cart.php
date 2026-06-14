<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$product_id = (int)($_POST['product_id'] ?? 0);
$quantity   = max(1, (int)($_POST['quantity'] ?? 1));

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

$check = $conn->query("SELECT id, stock FROM products WHERE id = $product_id AND stock > 0");
if ($check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Product not available']);
    exit;
}
$product = $check->fetch_assoc();
$stock = (int)$product['stock'];

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $exists = $conn->query("SELECT id FROM cart WHERE user_id = $uid AND product_id = $product_id");
    if ($exists->num_rows > 0) {
        $row = $exists->fetch_assoc();
        $cartId = (int)$row['id'];
        $current = $conn->query("SELECT quantity FROM cart WHERE id = $cartId")->fetch_assoc();
        $newQty = (int)$current['quantity'] + $quantity;
        if ($newQty > $stock) {
            echo json_encode(['success' => false, 'message' => 'Only ' . $stock . ' item(s) available.']);
            exit;
        }
        $conn->query("UPDATE cart SET quantity = $newQty WHERE id = $cartId");
    } else {
        if ($quantity > $stock) {
            echo json_encode(['success' => false, 'message' => 'Only ' . $stock . ' item(s) available.']);
            exit;
        }
        $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($uid, $product_id, $quantity)");
    }
} else {
    $sid = $conn->real_escape_string(session_id());
    $exists = $conn->query("SELECT id FROM cart WHERE session_id = '$sid' AND product_id = $product_id");
    if ($exists->num_rows > 0) {
        $row = $exists->fetch_assoc();
        $cartId = (int)$row['id'];
        $current = $conn->query("SELECT quantity FROM cart WHERE id = $cartId")->fetch_assoc();
        $newQty = (int)$current['quantity'] + $quantity;
        if ($newQty > $stock) {
            echo json_encode(['success' => false, 'message' => 'Only ' . $stock . ' item(s) available.']);
            exit;
        }
        $conn->query("UPDATE cart SET quantity = $newQty WHERE id = $cartId");
    } else {
        if ($quantity > $stock) {
            echo json_encode(['success' => false, 'message' => 'Only ' . $stock . ' item(s) available.']);
            exit;
        }
        $conn->query("INSERT INTO cart (session_id, product_id, quantity) VALUES ('$sid', $product_id, $quantity)");
    }
}

// Get cart count
$cartCount = getCartCount($conn);
echo json_encode(['success' => true, 'cart_count' => $cartCount]);

function getCartCount($conn) {
    if (isset($_SESSION['user_id'])) {
        $uid = (int)$_SESSION['user_id'];
        $r = $conn->query("SELECT SUM(quantity) as t FROM cart WHERE user_id = $uid");
    } else {
        $sid = $conn->real_escape_string(session_id());
        $r = $conn->query("SELECT SUM(quantity) as t FROM cart WHERE session_id = '$sid'");
    }
    return (int)($r->fetch_assoc()['t'] ?? 0);
}
