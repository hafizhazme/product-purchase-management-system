<?php
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    if (empty($username) || empty($password) || empty($email) || empty($role)) {
        echo "All fields are required!";
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        return;
    }

    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        echo "Password must be at least 8 characters long and include both letters and numbers!";
        return;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    // Check if username or email already exists
    $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Username or email already exists!";
        return;
    }

    $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $password, $email, $role);

    if ($stmt->execute()) {
        echo "User created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Insert user data
function createUser($username, $password, $email, $role) {
    global $conn;

    if (empty($username) || empty($password) || empty($email) || empty($role)) {
        echo "Validation failed: All fields are required.\n";
        return false;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Validation failed: Invalid email format.\n";
        return false;
    }

    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        echo "Validation failed: Password must be at least 8 characters long and include both letters and numbers.\n";
        return false;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    // Check if username or email already exists
    $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Validation failed: Username or email already exists.\n";
        return false;
    }

    // Insert user data
    $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $password, $email, $role);

    if ($stmt->execute()) {
        echo "User created successfully.\n";
        return true;
    } else {
        echo "Error: " . $stmt->error . "\n";
        return false;
    }
}

// Delete user
function deleteUser($user_id) {
    global $conn;

    // Ensure user exists
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $sql = "DELETE FROM users WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            echo "User deleted successfully.\n";
            return true; 
        } else {
            echo "Error deleting user: " . $stmt->error . "\n";
            return false; 
        }
    } else {
        echo "No user found with ID: $user_id\n";
        return false;
    }
}

function verifyUserDeletion($user_id) {
    global $conn;

    // Check if user still exists
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "User with ID: $user_id has been deleted successfully.\n";
        return true;
    } else {
        echo "User with ID: $user_id still exists.\n";
        return false;
    }
}

