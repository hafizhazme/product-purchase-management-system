<?php
// Include the database connection
include('config.php');
include('productFunction.php');

// Start the session
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Get admin details from session
$username = $_SESSION['username'];

// Fetch admin data from the database
$sql = "SELECT * FROM users WHERE username = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Fetch counts from the database
$sql_users = "SELECT COUNT(*) AS total_users FROM users";
$result_users = $conn->query($sql_users);
$total_users = $result_users->fetch_assoc()['total_users'];

$sql_products = "SELECT COUNT(*) AS total_products FROM products";
$result_products = $conn->query($sql_products);
$total_products = $result_products->fetch_assoc()['total_products'];

$sql_orders = "SELECT COUNT(*) AS total_orders FROM orders";
$result_orders = $conn->query($sql_orders);
$total_orders = $result_orders->fetch_assoc()['total_orders'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="page-header">
        <img src="logo.png" alt="Ayam Goreng Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
        <span>"ayam goreng"</span>
    </header>

      <!-- Sidebar -->
      <div class="sidebar">
        <h3>Menu</h3>
        <ul>
            <li><a href="adminHome.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="manageUser.php"><i class="fas fa-users"></i> Manage User</a></li>
            <li><a href="manageProduct.php"><i class="fas fa-box"></i> Manage Product</a></li>
            <li><a href="adminReview.php"><i class="fas fa-comments"></i> Reviews</a></li>
            <li><a href="viewStatistics.php"><i class="fas fa-chart-bar"></i> View Statistics</a></li>
            <li><a href="adminSettings.php"><i class="fas fa-user"></i> Profile Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
        <footer>
            <p>&copy; <a href="aboutMeAdmin.php" style="text-decoration: none; color: inherit;">pais 2024</a></p>
        </footer>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>Welcome, <?php echo htmlspecialchars($admin['username']); ?>!</h2>
        <p><span class="role-badge">Role: <?php echo htmlspecialchars($_SESSION['role']); ?></span></p>
        <div class="stats-widgets">
            <div class="widget">
                <h3><i class="fas fa-users"></i> Total Users</h3>
                <p><?php echo $total_users; ?></p>
            </div>
            <div class="widget">
                <h3><i class="fas fa-box"></i> Total Products</h3>
                <p><?php echo $total_products; ?></p>
            </div>
            <div class="widget">
                <h3><i class="fas fa-calendar-check"></i> Total Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
