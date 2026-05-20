<?php
// Include database connection
include('config.php');

// Check if the user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get form data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];  // Assuming the user ID is stored in the session
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];

    // Insert the review into the database
    $sql_insert_review = "INSERT INTO reviews (user_id, product_id, rating, comments) VALUES (?, ?, ?, ?)";
    $stmt_insert_review = $conn->prepare($sql_insert_review);
    $stmt_insert_review->bind_param("iiis", $user_id, $product_id, $rating, $comments);

    if ($stmt_insert_review->execute()) {
        header("Location: productReviews.php?product_id=" . $product_id);  // Redirect to the reviews page
    } else {
        echo "Error submitting your review.";
    }
}
?>
