<?php
// Include database connection
include('config.php');

// Start session
session_start();

// Check if admin is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Check if the product_id is provided in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Fetch the product details to get the image file name
    $sql = "SELECT image FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();

        // Delete the image file from the server, if exists
        $image_path = 'img/' . $product['image'];
        if (file_exists($image_path) && !empty($product['image'])) {
            unlink($image_path);
        }

        // Delete the product from the database
        $delete_sql = "DELETE FROM products WHERE product_id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $product_id);

        if ($delete_stmt->execute()) {
            // Redirect to manageProduct.php with success message
            header("Location: manageProduct.php?msg=ProductDeleted");
            exit;
        } else {
            // Handle database error
            header("Location: manageProduct.php?msg=ErrorDeleting");
            exit;
        }
    } else {
        // Product not found
        header("Location: manageProduct.php?msg=ProductNotFound");
        exit;
    }
} else {
    // Invalid request
    header("Location: manageProduct.php?msg=InvalidRequest");
    exit;
}
?>
