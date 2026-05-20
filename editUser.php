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

// Check if user ID is provided
if (!isset($_GET['id'])) {
    header("Location: manageUser.php");
    exit;
}

$user_id = $_GET['id'];

// Fetch the user details
$sql = "SELECT username, email, role FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: manageUser.php");
    exit;
}

$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $username, $email, $role, $user_id);

    if ($stmt->execute()) {
        header("Location: manageUser.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css">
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
        <h2>
            <a href="manageUser.php" class="back-icon" style="margin-right: 10px; text-decoration: none;">
                <i class="fas fa-arrow-circle-left" style="font-size: 1em; color: #333;"></i>
            </a>
            Edit User
        </h2>

        <?php if (isset($error)) { ?>
            <div class="error"> <?php echo $error; ?> </div>
        <?php } ?>

        <div class="form-container">
            <form action="" method="POST">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>

                <input type="submit" value="Save Changes">
            </form>
        </div>
    </div>
</body>
</html>
