<?php
// Include database connection
include('config.php');
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch order history for the current user
$query = "
    SELECT o.order_id, o.order_date, o.total_price, 
           GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    WHERE o.user_id = ?
    GROUP BY o.order_id, o.order_date, o.total_price
    ORDER BY o.order_date DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$order_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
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
        <h2>Order History</h2>
        <div class="card">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Order Date</th>
                        <th>Products</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $order_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                            <td><?php echo htmlspecialchars($order['product_names']); ?></td>
                            <td>RM<?php echo htmlspecialchars(number_format($order['total_price'], 2)); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
