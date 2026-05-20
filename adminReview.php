<?php
// Include the database connection
include('config.php');

// Start the session
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Delete review logic
if (isset($_GET['delete_review_id'])) {
    $review_id = $_GET['delete_review_id'];
    
    // Delete the review from the database
    $sql_delete = "DELETE FROM reviews WHERE review_id = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("i", $review_id);
    
    if ($stmt->execute()) {
        // Redirect to avoid re-submission if the page is refreshed
        header("Location: adminReview.php");
        exit;
    } else {
        $error = "Error deleting review: " . $conn->error;
    }
}

// Fetch reviews with associated user and product information
$sql = "
    SELECT r.review_id, u.username AS user_name, p.name AS product_name, r.rating, r.comments AS review
    FROM reviews r
    JOIN users u ON r.user_id = u.user_id
    JOIN products p ON r.product_id = p.product_id
    ORDER BY r.created_at DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews</title>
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
        <h2>Reviews</h2>

        <div class="table-container">
            <table class="review-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Product</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['review_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td><?php echo $row['rating']; ?> / 5</td>
                            <td><?php echo htmlspecialchars($row['review']); ?></td>
                            <td>
                                <a href="adminReview.php?delete_review_id=<?php echo $row['review_id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this review?');" 
                                   class="delete-btn">
                                   <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
