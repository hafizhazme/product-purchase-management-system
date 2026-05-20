<?php
// Include the database connection
include('config.php');

// Start the session
session_start();

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT); // Securely hash password
    $role = $_POST['role'];

    // Check for existing username or email
    $checkQuery = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User already exists
        $_SESSION['error'] = "Username or email already exists!";
        header("Location: addUser.php");
        exit;
    }

    // Insert new user
    $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $password, $role);

    if ($stmt->execute()) {
        $_SESSION['success'] = "User added successfully!";
        header("Location: manageUser.php");
    } else {
        $_SESSION['error'] = "Error adding user: " . $stmt->error;
        header("Location: addUser.php");
    }
    exit;
} else {
    // Redirect if accessed without POST
    header("Location: addUser.php");
    exit;
}
?>
