<?php
// Include the review functions with the correct absolute path
require_once('C:/xampp/htdocs/ind_assgn/reviewFunction.php');
require_once('C:/xampp/htdocs/ind_assgn/config.php'); // Assuming the database connection file is named config.php

// Check if the user exists, if not create one for testing
function ensureUserExists() {
    global $conn;
    
    // Check if the user exists
    $sql = "SELECT * FROM users WHERE username = 'testuser'";  // Use the username to check if the test user exists
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // User does not exist, create the user for testing
        echo "Creating test user...\n";
        $sql = "INSERT INTO users (username, password, email, role) VALUES ('testuser', 'password123', 'testuser@example.com', 'user')";
        if ($conn->query($sql)) {
            echo "Test user created successfully.\n";
        } else {
            echo "Error creating test user: " . $conn->error;
            exit;
        }
    } else {
        echo "Test user already exists.\n";
    }
}

// Ensure a product exists for testing
function ensureProductExists() {
    global $conn;
    
    // Check if the product exists
    $sql = "SELECT * FROM products WHERE product_id = 1";  // Check if product with ID 1 exists
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Product does not exist, create the product for testing
        echo "Creating test product...\n";
        $sql = "INSERT INTO products (product_id, name, description, price, image, created_at, category) 
                VALUES (1, 'Test Product', 'A test product for review functionality', 9.99, 'test-product.jpg', NOW(), 'Test Category')";
        if ($conn->query($sql)) {
            echo "Test product created successfully.\n";
        } else {
            echo "Error creating test product: " . $conn->error;
            exit;
        }
    } else {
        echo "Test product already exists.\n";
    }
    
    // Re-check if the product exists after creation attempt
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = 1");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "Test product confirmed in database.\n";
    } else {
        echo "Test product still not found after creation attempt.\n";
        exit;
    }
}

// Get the user_id of the test user
function getTestUserId() {
    global $conn;
    
    $sql = "SELECT user_id FROM users WHERE username = 'testuser'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['user_id'];
    }
    
    return null;
}

// Clean up previous test data before starting the test
echo "Cleaning up test data...\n";
$reviews = getReviews();
foreach ($reviews as $review) {
    deleteReview($review['review_id']);
}
echo "Test data cleaned up successfully.\n";

// Ensure the user exists for testing
ensureUserExists();

// Ensure the product exists for testing
ensureProductExists();

// Retrieve the user_id for the test user
$user_id = getTestUserId();
if ($user_id === null) {
    echo "Error: Test user not found. Aborting test.\n";
    exit;
}

// Test Case 1: Create Review
echo "Test Case 1: Create Review\n";
createReview($user_id, 1, 5, "Excellent product!");  // Use the correct user_id

// Test Case 2: Get Reviews
echo "Test Case 2: Get Reviews\n";
$reviews = getReviews(1); // Fetch reviews for product ID 1
print_r($reviews);

// Test Case 3: Update Review
echo "Test Case 3: Update Review\n";
updateReview($reviews[0]['review_id'], 4, "Updated review: Good product!");

// Fetch and display the updated review
$updatedReviews = getReviews(1); // Fetch reviews again for product ID 1
print_r($updatedReviews);

// Test Case 4: Delete Review
echo "Test Case 4: Delete Review\n";
deleteReview($reviews[0]['review_id']);

// Test Case 5: Fetch Reviews After Deletion
echo "Test Case 5: Fetch Reviews After Deletion\n";
$reviewsAfterDelete = getReviews(1); // Fetch reviews again for product ID 1
print_r($reviewsAfterDelete);
?>
