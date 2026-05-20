<?php
include('config.php');

// Handle form submission for creating a user
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password']; // We will hash it later
    $email = $_POST['email'];
    $role = $_POST['role'];

    // Validation
    if (empty($username) || empty($password) || empty($email) || empty($role)) {
        echo "All fields are required!";
        return;
    }

    // Validate Email Format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        return;
    }

    // Password strength validation (at least 8 characters, 1 number, 1 letter)
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        echo "Password must be at least 8 characters long and include both letters and numbers!";
        return;
    }

    // Hash password for security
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

    // Insert user data into the database
    $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $password, $email, $role);

    if ($stmt->execute()) {
        echo "User created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

function createUser($username, $password, $email, $role) {
    global $conn;

    // Validation
    if (empty($username) || empty($password) || empty($email) || empty($role)) {
        echo "Validation failed: All fields are required.\n";
        return false;
    }

    // Validate Email Format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Validation failed: Invalid email format.\n";
        return false;
    }

    // Password strength validation (at least 8 characters, 1 number, 1 letter)
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        echo "Validation failed: Password must be at least 8 characters long and include both letters and numbers.\n";
        return false;
    }

    // Hash password for security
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

    // Insert user data into the database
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

// Function to delete a user
function deleteUser($user_id) {
    global $conn;

    // Ensure the user exists before trying to delete
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Proceed with deletion if the user exists
        $sql = "DELETE FROM users WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            echo "User deleted successfully.\n";
            return true; // Return success
        } else {
            echo "Error deleting user: " . $stmt->error . "\n";
            return false; // Return failure
        }
    } else {
        echo "No user found with ID: $user_id\n";
        return false; // Return failure
    }
}

// Function to verify user deletion
function verifyUserDeletion($user_id) {
    global $conn;

    // Check if the user still exists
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

