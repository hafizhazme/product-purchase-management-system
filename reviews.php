<?php
// Include database connection
include('config.php');

// Fetch all products
$sql_products = "SELECT * FROM products";
$result_products = $conn->query($sql_products);

// Check if there are products
if ($result_products->num_rows > 0):
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Reviews</title>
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
        <h2>All Products</h2>

        <div class="grid">
            <?php while ($product = $result_products->fetch_assoc()): ?>
                <div class="item">
                    <img src="img/<?php echo htmlspecialchars($product['image'] ?? ''); ?>" alt="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
                    <h4><?php echo htmlspecialchars($product['name'] ?? ''); ?></h4>
                    <p><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>
                    <a href="productReviews.php?product_id=<?php echo $product['product_id']; ?>" class="btn">View Reviews</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>

<?php
else:
    echo "No products available.";
endif;
?>
