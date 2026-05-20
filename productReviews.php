<?php
// Include database connection
include('config.php');

// Get product_id from the URL
$product_id = isset($_GET['product_id']) ? $_GET['product_id'] : 0;

// Fetch product details
$sql_product = "SELECT * FROM products WHERE product_id = ?";
$stmt_product = $conn->prepare($sql_product);
$stmt_product->bind_param("i", $product_id);
$stmt_product->execute();
$result_product = $stmt_product->get_result();

if ($result_product->num_rows > 0):
    $product = $result_product->fetch_assoc();
    
    // Fetch reviews for this product
    $sql_reviews = "SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.user_id WHERE r.product_id = ?";
    $stmt_reviews = $conn->prepare($sql_reviews);
    $stmt_reviews->bind_param("i", $product_id);
    $stmt_reviews->execute();
    $result_reviews = $stmt_reviews->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews for <?php echo htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="page-header">
        <img src="logo.png" alt="Ayam Goreng Logo">
        <span>"ayam goreng"</span>
    </header>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Menu</h3>
        <ul>
            <li><a href="userHome.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="browseMenu.php"><i class="fas fa-utensils"></i> Menu</a></li>
            <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
            <li><a href="orderHistory.php"><i class="fas fa-history"></i> Order History</a></li>
            <li><a href="reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
            <li><a href="userSettings.php"><i class="fas fa-user"></i> Profile Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
        <footer>
            <p>&copy; <a href="aboutMeUser.php" style="text-decoration: none; color: inherit;">pais 2024</a></p>
        </footer>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>
            <a href="reviews.php" class="back-icon" style="margin-right: 10px; text-decoration: none;">
                <i class="fas fa-arrow-circle-left" style="font-size: 1.2em; color: #333;"></i>
            </a>
            Reviews for <?php echo htmlspecialchars($product['name']); ?>
        </h2>

        <!-- Display existing reviews -->
        <div class="reviews-list card">
            <?php while ($review = $result_reviews->fetch_assoc()): ?>
                <div class="review-item">
                    <p><strong><?php echo htmlspecialchars($review['username']); ?></strong> (Rating: <?php echo $review['rating']; ?>/5)</p>
                    <p><?php echo nl2br(htmlspecialchars($review['comments'])); ?></p>
                    <p><small>Reviewed on: <?php echo $review['created_at']; ?></small></p>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Review submission form -->
        <h3 class="form-heading">Submit Your Review</h3>
        <form action="submitReview.php" method="POST" class="review-form">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

            <div class="form-group">
                <label for="rating" class="form-label">Rating (1-5):</label>
                <input type="number" name="rating" min="1" max="5" required class="form-input">
            </div>

            <div class="form-group">
                <label for="comments" class="form-label">Comments:</label>
                <textarea name="comments" rows="4" required class="form-textarea"></textarea>
            </div>

            <button type="submit" class="form-submit">Submit Review</button>
        </form>
    </div>
</body>
</html>

<?php
else:
    echo "Product not found.";
endif;
?>
