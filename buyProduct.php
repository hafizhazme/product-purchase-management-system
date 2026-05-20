<?php
// Include database connection
include('config.php');

// Start session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get the logged-in user's details
$username = $_SESSION['username'];
$sql_user = "SELECT user_id FROM users WHERE username = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("s", $username);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();
    $user_id = $user['user_id'];
} else {
    echo "User not found.";
    exit;
}

// Check if product ID and quantity are provided
if (!isset($_POST['product_id']) || empty($_POST['product_id']) || !isset($_POST['quantity']) || empty($_POST['quantity'])) {
    echo "Invalid product or quantity.";
    exit;
}

$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);

// Ensure quantity is valid
if ($quantity <= 0) {
    echo "Invalid quantity.";
    exit;
}

// Fetch product details
$sql_product = "SELECT * FROM products WHERE product_id = ?";
$stmt_product = $conn->prepare($sql_product);
$stmt_product->bind_param("i", $product_id);
$stmt_product->execute();
$result_product = $stmt_product->get_result();

if ($result_product->num_rows > 0) {
    $product = $result_product->fetch_assoc();
    $product_price = $product['price'];
    $product_name = $product['name'];
} else {
    echo "Product not found.";
    exit;
}

// Calculate total price
$total_price = $product_price * $quantity;

// Create a new order
$sql_order = "INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'pending')";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("id", $user_id, $total_price);
$stmt_order->execute();

// Get the inserted order ID
$order_id = $stmt_order->insert_id;

// Insert into order_items
$sql_order_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
$stmt_order_item = $conn->prepare($sql_order_item);
$stmt_order_item->bind_param("iiid", $order_id, $product_id, $quantity, $product_price);
$stmt_order_item->execute();

// Redirect to the order history page with a success message
header("Location: orderHistory.php?success=1");
exit;
?>
