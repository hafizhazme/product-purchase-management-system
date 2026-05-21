<?php
include('config.php');

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id']; 
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];

    // Insert Review
    $sql_insert_review = "INSERT INTO reviews (user_id, product_id, rating, comments) VALUES (?, ?, ?, ?)";
    $stmt_insert_review = $conn->prepare($sql_insert_review);
    $stmt_insert_review->bind_param("iiis", $user_id, $product_id, $rating, $comments);

    if ($stmt_insert_review->execute()) {
        header("Location: productReviews.php?product_id=" . $product_id);
    } else {
        echo "Error submitting your review.";
    }
}
?>
