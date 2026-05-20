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

// Check if a user ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manageUser.php?error=Invalid user ID");
    exit;
}

$user_id = $_GET['id'];

// Prevent admin from deleting their own account (optional)
if ($user_id == $_SESSION['user_id']) {
    header("Location: manageUser.php?error=You cannot delete your own account");
    exit;
}

// Delete user from the database
$sql = "DELETE FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    header("Location: manageUser.php?success=User deleted successfully");
    exit;
} else {
    header("Location: manageUser.php?error=Failed to delete user");
    exit;
}
?>
