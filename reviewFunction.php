<?php
include('config.php');

// Create Review
function createReview($user_id, $product_id, $rating, $comments) {
    global $conn;
    if ($rating < 1 || $rating > 5) {
        echo "Invalid rating! Rating must be between 1 and 5.";
        return;
    }
    
    $comments = htmlspecialchars($comments, ENT_QUOTES, 'UTF-8');
    
    $sql = "SELECT * FROM reviews WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "You have already reviewed this product!";
        return;
    }

    $sql = "INSERT INTO reviews (user_id, product_id, rating, comments, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param("iiis", $user_id, $product_id, $rating, $comments);
    
    if ($stmt->execute()) {
        echo "Review added successfully!";
    } else {
        error_log("Error: " . $stmt->error);
        echo "Error: Unable to add review.";
    }
    
    $stmt->close();
}

// Delete Review
function deleteReview($review_id) {
    global $conn;
    
    $sql = "DELETE FROM reviews WHERE review_id = ?";
    
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param("i", $review_id);
    
    if ($stmt->execute()) {
        echo "Review deleted successfully!";
    } else {
        error_log("Error: " . $stmt->error);
        echo "Error: Unable to delete review.";
    }
    
    $stmt->close();
}

// Get Review
function getReviews($product_id = null, $user_id = null) {
    global $conn;
    
    if ($product_id) {
        $sql = "SELECT * FROM reviews WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
    } elseif ($user_id) {
        $sql = "SELECT * FROM reviews WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
    } else {
        $sql = "SELECT * FROM reviews";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    
    $result = $stmt->get_result();
    
    $reviews = $result->fetch_all(MYSQLI_ASSOC);
    
    if (empty($reviews)) {
        echo "No reviews found.";
        return [];
    }
    
    return $reviews;
    
    $stmt->close();
}

// Update Review
function updateReview($review_id, $rating, $comments) {
    global $conn;
    
    if ($rating < 1 || $rating > 5) {
        echo "Invalid rating! Rating must be between 1 and 5.";
        return;
    }
    
    $comments = htmlspecialchars($comments, ENT_QUOTES, 'UTF-8');
    
    $sql = "UPDATE reviews SET rating = ?, comments = ? WHERE review_id = ?";
    
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param("isi", $rating, $comments, $review_id);
    
    if ($stmt->execute()) {
        echo "Review updated successfully!";
    } else {
        error_log("Error: " . $stmt->error); 
        echo "Error: Unable to update review.";
    }
    
    $stmt->close();
}

?>