<?php
// Include the necessary files
include('../config.php');
include('../userFunction.php');

echo "Testing User Functions:\n";

// Clear existing test data before running the tests
echo "Clearing existing test data...\n";
deleteUser(9); // Optionally, you could iterate through user IDs if needed

// Test Case 1: Create User
function testCreateUser($conn) {
    echo "Test Case 1: Create User\n";

    $username = "newuser";
    $password = "password123";
    $email = "newuser@example.com";
    $role = "user";

    // Call the function to create a user
    if (createUser($username, $password, $email, $role)) {
        echo "User created successfully.\n";
    } else {
        echo "Failed to create user.\n";
    }
}

// Test Case 2: Fetch Users
function testFetchUsers($conn) {
    echo "Test Case 2: Fetch Users\n";

    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "Fetched " . $result->num_rows . " users.\n";
        while ($user = $result->fetch_assoc()) {
            print_r($user);
        }
    } else {
        echo "No users found.\n";
    }
}

// Test Case 3: Update User
function testUpdateUser($conn) {
    echo "Test Case 3: Update User\n";

    // Fetch user_id dynamically based on username
    $username = "newuser";  // Assuming we want to update this user
    $sql = "SELECT user_id FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['user_id'];

        // New data for the user
        $new_email = "updateduser@example.com";
        $new_role = "admin";

        // Update the user's information
        $sql = "UPDATE users SET email = ?, role = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $new_email, $new_role, $user_id);

        if ($stmt->execute()) {
            echo "User updated successfully.\n";
        } else {
            echo "Failed to update user: " . $stmt->error . "\n";
        }
    } else {
        echo "User not found for update.\n";
    }
}

// Test Case 4: Delete User
function testDeleteUser($conn) {
    echo "Test Case 4: Delete User\n";

    // Fetch user_id dynamically based on username
    $username = "newuser";  // Assuming we want to delete this user
    $sql = "SELECT user_id FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['user_id'];

        // Call deleteUser function
        if (deleteUser($user_id)) {
            // Verify deletion
            verifyUserDeletion($user_id);
        }
    } else {
        echo "User not found for deletion.\n";
    }
}

// Run tests
testCreateUser($conn);
testFetchUsers($conn);
testUpdateUser($conn); // Update test case
testFetchUsers($conn); // Fetch users after update
testDeleteUser($conn); // Delete test case
testFetchUsers($conn); // Fetch users after deletion
?>
