<?php
include('config.php');

// Create Review
function createReview($user_id, $product_id, $rating, $comments) {
    global $conn; // Assuming $conn is the database connection object
    
    // Validate input
    if ($rating < 1 || $rating > 5) {
        echo "Invalid rating! Rating must be between 1 and 5.";
        return;
    }
    
    // Sanitize comments to avoid XSS or SQL injection
    $comments = htmlspecialchars($comments, ENT_QUOTES, 'UTF-8');
    
    // Check if a review already exists for this user and product
    $sql = "SELECT * FROM reviews WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "You have already reviewed this product!";
        return;
    }

    // Prepare SQL statement to insert a new review
    $sql = "INSERT INTO reviews (user_id, product_id, rating, comments, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameters
    $stmt->bind_param("iiis", $user_id, $product_id, $rating, $comments);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Review added successfully!";
    } else {
        error_log("Error: " . $stmt->error);  // Log the error for debugging
        echo "Error: Unable to add review.";
    }
    
    // Close the statement
    $stmt->close();
}

// Delete Review
function deleteReview($review_id) {
    global $conn; // Assuming $conn is the database connection object
    
    // Prepare SQL statement to delete the review
    $sql = "DELETE FROM reviews WHERE review_id = ?";
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameter
    $stmt->bind_param("i", $review_id);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Review deleted successfully!";
    } else {
        error_log("Error: " . $stmt->error);  // Log the error for debugging
        echo "Error: Unable to delete review.";
    }
    
    // Close the statement
    $stmt->close();
}

// Get Reviews
function getReviews($product_id = null, $user_id = null) {
    global $conn; // Assuming $conn is the database connection object
    
    if ($product_id) {
        // Fetch reviews for a specific product
        $sql = "SELECT * FROM reviews WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
    } elseif ($user_id) {
        // Fetch reviews written by a specific user
        $sql = "SELECT * FROM reviews WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
    } else {
        // Fetch all reviews
        $sql = "SELECT * FROM reviews";
        $stmt = $conn->prepare($sql);
    }
    
    // Execute the statement
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    
    // Fetch reviews as an associative array
    $reviews = $result->fetch_all(MYSQLI_ASSOC);
    
    // Handle no reviews found
    if (empty($reviews)) {
        echo "No reviews found.";
        return [];
    }
    
    // Return the result
    return $reviews;
    
    // Close the statement
    $stmt->close();
}

// Update Review
function updateReview($review_id, $rating, $comments) {
    global $conn; // Assuming $conn is the database connection object
    
    // Validate input
    if ($rating < 1 || $rating > 5) {
        echo "Invalid rating! Rating must be between 1 and 5.";
        return;
    }
    
    // Sanitize comments to avoid XSS or SQL injection
    $comments = htmlspecialchars($comments, ENT_QUOTES, 'UTF-8');
    
    // Prepare SQL statement to update the review
    $sql = "UPDATE reviews SET rating = ?, comments = ? WHERE review_id = ?";
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameters
    $stmt->bind_param("isi", $rating, $comments, $review_id);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Review updated successfully!";
    } else {
        error_log("Error: " . $stmt->error);  // Log the error for debugging
        echo "Error: Unable to update review.";
    }
    
    // Close the statement
    $stmt->close();
}

?>