<?php
session_start();
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($role)) {
        echo "<script>alert('All fields are required.');</script>";
        echo "<script>window.location.href = 'register.php';</script>";
        exit();
    }

    // Check if username or email already exists
    $stmt = $conn->prepare("SELECT username, email FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username or email already exists.');</script>";
        echo "<script>window.location.href = 'register.php';</script>";
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the user into the database
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful.');</script>";
        echo "<script>window.location.href = 'login.php';</script>";
    } else {
        echo "<script>alert('Registration failed.');</script>";
        echo "<script>window.location.href = 'register.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Invalid request method.');</script>";
    echo "<script>window.location.href = 'register.php';</script>";
}
?>
