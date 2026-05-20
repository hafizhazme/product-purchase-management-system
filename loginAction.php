<?php
session_start();
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Check if the username exists
    $stmt = $conn->prepare("SELECT username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: adminDashboard.php");
            } elseif ($row['role'] === 'user') {
                header("Location: userDashboard.php");
            } else {
                echo "Invalid role.";
            }
            exit();
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "No user found.";
    }
    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
