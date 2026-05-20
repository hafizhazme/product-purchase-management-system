<?php
// Include database connection
include('config.php');

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Fetch current user information
$user_id = $_SESSION['user_id'];
$sql = "SELECT username, email FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];

        // Update user information
        $sql_update = "UPDATE users SET username = ?, email = ? WHERE user_id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssi", $username, $email, $user_id);

        if ($stmt_update->execute()) {
            $success_message = "Profile updated successfully.";
            $user['username'] = $username;
            $user['email'] = $email;
        } else {
            $error_message = "An error occurred while updating your profile.";
        }
    }

    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

        // Verify current password
        $sql_password = "SELECT password FROM users WHERE user_id = ?";
        $stmt_password = $conn->prepare($sql_password);
        $stmt_password->bind_param("i", $user_id);
        $stmt_password->execute();
        $result_password = $stmt_password->get_result();
        $user_password = $result_password->fetch_assoc()['password'];

        if (password_verify($current_password, $user_password)) {
            // Update password
            $sql_update_password = "UPDATE users SET password = ? WHERE user_id = ?";
            $stmt_update_password = $conn->prepare($sql_update_password);
            $stmt_update_password->bind_param("si", $new_password, $user_id);

            if ($stmt_update_password->execute()) {
                $success_message = "Password changed successfully.";
            } else {
                $error_message = "An error occurred while changing your password.";
            }
        } else {
            $error_message = "Current password is incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 20px;
        }
        .profile-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
        }
        .profile-section h3 {
            margin-bottom: 15px;
            font-size: 1.2em;
            color: #333;
        }
        .profile-section label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .profile-section input[type="text"],
        .profile-section input[type="email"],
        .profile-section input[type="password"],
        .profile-section input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1em;
        }
        .profile-section input[type="submit"] {
            background-color: #333;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .profile-section input[type="submit"]:hover {
            background-color: #555;
        }
    </style>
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
    <h2>Profile Settings</h2>

    <?php if (isset($success_message)) { ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php } ?>
    <?php if (isset($error_message)) { ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php } ?>

    <div class="profile-container">
        <!-- Update Profile Section -->
        <div class="form-container">
            <form method="POST" action="">
                <h3>Update Profile</h3>
                <label for="username">Name</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                <input type="submit" name="update_profile" value="Update Profile">
            </form>
        </div>

        <!-- Change Password Section -->
        <div class="form-container">
            <form method="POST" action="">
                <h3>Change Password</h3>
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required>
                <input type="submit" name="change_password" value="Change Password">
            </form>
        </div>
    </div>
    </div>
</body>
</html>
