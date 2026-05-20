<?php
// Include the database connection
include('config.php');

// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get user details from session
$username = $_SESSION['username'];

// Fetch three random products for recommendations
$recommendations = [];
$sql_recommendations = "SELECT * FROM products ORDER BY RAND() LIMIT 3";
$result_recommendations = $conn->query($sql_recommendations);
if ($result_recommendations->num_rows > 0) {
    while ($row = $result_recommendations->fetch_assoc()) {
        $recommendations[] = $row;
    }
}

// Fetch recent orders with product details
$recent_orders = [];
$sql_orders = "
    SELECT 
        o.order_id, 
        oi.price, 
        o.order_date, 
        p.name AS product_name 
    FROM 
        orders o
    JOIN 
        order_items oi ON o.order_id = oi.order_id
    JOIN 
        products p ON oi.product_id = p.product_id
    WHERE 
        o.user_id = (SELECT user_id FROM users WHERE username = ?)
    ORDER BY 
        o.order_date DESC";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param("s", $username);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
if ($result_orders->num_rows > 0) {
    while ($row = $result_orders->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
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
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>

        <!-- Recommendations Section -->
        <div class="section">
            <h3>Recommended for You</h3>
            <div class="grid">
                <?php foreach ($recommendations as $product): ?>
                    <div class="item">
                        <img src="img/<?php echo htmlspecialchars($product['image'] ?? ''); ?>" alt="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
                        <h4><?php echo htmlspecialchars($product['name'] ?? ''); ?></h4>
                        <p><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>
                        <p><strong>RM<?php echo htmlspecialchars($product['price'] ?? ''); ?></strong></p>
                        <button class="buy-button" onclick="location.href='browseMenu.php?id=<?php echo $product['product_id']; ?>'">Buy Now</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <!-- Recent Orders Section -->
    <div class="section">
    <h3>Recent Orders</h3>
    <div class="orders-container">
        <?php foreach ($recent_orders as $order): ?>
            <div class="order-row">
                <p><strong>Product:</strong> <?php echo htmlspecialchars($order['product_name']); ?></p>
                <p><strong>Price:</strong> RM<?php echo htmlspecialchars($order['price']); ?></p>
                <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="orderHistory.php" class="view-all-orders">View All Orders</a>
</div>


</body>
</html>
