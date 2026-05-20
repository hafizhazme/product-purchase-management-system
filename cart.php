<?php
// Include database connection
include('config.php');

// Start session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get the current user ID
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_id = $user['user_id'];

// Fetch cart items for the current user
$sql = "SELECT c.cart_id, p.image, p.name, c.quantity, p.price
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculate total price
$total_price = 0;
foreach ($cart_items as $item) {
    $total_price += $item['quantity'] * $item['price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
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
        <h2>Your Cart</h2>
        <div class="card">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><img src="img/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 100px;"></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td>RM<?php echo htmlspecialchars(number_format($item['price'], 2)); ?></td>
                            <td>RM<?php echo htmlspecialchars(number_format($item['quantity'] * $item['price'], 2)); ?></td>
                            <td>
                                <form method="post" action="deleteCartItem.php" style="display:inline;">
                                    <input type="hidden" name="cart_id" value="<?php echo htmlspecialchars($item['cart_id']); ?>">
                                    <button type="submit" class="delete-btn"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary" style="margin-top: 20px; text-align: right;">
                <h3>Total: RM<?php echo htmlspecialchars(number_format($total_price, 2)); ?></h3>
                <form method="post" action="finalizeOrder.php">
                    <button type="submit" class="finalize-btn">Finalize Order</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
