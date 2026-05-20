<?php
// Include database connection
include('config.php');

// Start session
session_start();

// Check if admin is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch statistics data
$sql_users = "SELECT COUNT(*) AS total_users FROM users";
$result_users = $conn->query($sql_users);
$total_users = $result_users->fetch_assoc()['total_users'];

$sql_products = "SELECT COUNT(*) AS total_products FROM products";
$result_products = $conn->query($sql_products);
$total_products = $result_products->fetch_assoc()['total_products'];

$sql_orders = "SELECT COUNT(*) AS total_orders FROM orders";
$result_orders = $conn->query($sql_orders);
$total_orders = $result_orders->fetch_assoc()['total_orders'];

$sql_revenue = "SELECT SUM(total_price) AS total_revenue FROM orders";
$result_revenue = $conn->query($sql_revenue);
$total_revenue = $result_revenue->fetch_assoc()['total_revenue'];

// Fetch monthly revenue data
$sql_monthly_revenue = "
    SELECT 
        DATE_FORMAT(order_date, '%M') AS month, 
        SUM(total_price) AS revenue 
    FROM orders
    GROUP BY DATE_FORMAT(order_date, '%Y-%m')
    ORDER BY DATE_FORMAT(order_date, '%Y-%m') ASC";
$result_monthly_revenue = $conn->query($sql_monthly_revenue);

// Prepare data for JavaScript
$months = [];
$revenues = [];
while ($row = $result_monthly_revenue->fetch_assoc()) {
    $months[] = $row['month'];
    $revenues[] = $row['revenue'];
}

// Convert PHP arrays to JSON for JavaScript
$months_json = json_encode($months);
$revenues_json = json_encode($revenues);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Statistics</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <h2>View Statistics</h2>

        <!-- Statistics Widgets -->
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
                <h3><i class="fas fa-shopping-cart"></i> Total Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>
            <div class="widget">
                <h3><i class="fas fa-dollar-sign"></i> Total Revenue</h3>
                <p>$<?php echo number_format($total_revenue, 2); ?></p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="chart-container" style="margin-top: 40px;">
            <h3>Monthly Revenue</h3>
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script>
        // Monthly revenue data
        const revenueData = {
            labels: <?php echo $months_json; ?>, // Months from PHP
            datasets: [{
                label: 'Revenue',
                data: <?php echo $revenues_json; ?>, // Revenues from PHP
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        };

        // Chart configuration
        const configRevenueChart = {
            type: 'line',
            data: revenueData,
            options: {
                responsive: true
            }
        };

        // Render the chart
        const revenueChart = new Chart(
            document.getElementById('revenueChart'),
            configRevenueChart
        );
    </script>
</body>
</html>
