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

// Get user ID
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

// Get product ID and quantity from POST request
$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);

// Check if product is already in the cart
$sql_check_cart = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
$stmt_check_cart = $conn->prepare($sql_check_cart);
$stmt_check_cart->bind_param("ii", $user_id, $product_id);
$stmt_check_cart->execute();
$result_check_cart = $stmt_check_cart->get_result();

if ($result_check_cart->num_rows > 0) {
    // Update the quantity if the product is already in the cart
    $sql_update_cart = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
    $stmt_update_cart = $conn->prepare($sql_update_cart);
    $stmt_update_cart->bind_param("iii", $quantity, $user_id, $product_id);
    $stmt_update_cart->execute();
} else {
    // Add new item to cart
    $sql_add_cart = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmt_add_cart = $conn->prepare($sql_add_cart);
    $stmt_add_cart->bind_param("iii", $user_id, $product_id, $quantity);
    $stmt_add_cart->execute();
}

// Redirect back to the menu page
header("Location: browseMenu.php?cart=success");
exit;
?>
