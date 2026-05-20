<?php
// Include necessary files and database configuration
include('../config.php'); // Adjust path based on your directory structure
include('../reservationFunction.php'); // Functions for reservations

echo "Testing Reservation Functions:\n";

// Test Case 1: Create Reservation
function testCreateReservation($conn) {
    echo "Test Case 1: Create Reservation\n";

    $user_id = 1; // Replace with a valid user_id from the users table
    $product_id = 1; // Replace with a valid product_id from the products table
    $reservation_time = date('Y-m-d H:i:s', strtotime('+1 day')); // Valid future timestamp
    $status = "pending"; // Valid status

    $result = createReservation($user_id, $product_id, $reservation_time, $status);

    if ($result) {
        echo "Reservation created successfully.\n";
    } else {
        echo "Failed to create reservation.\n";
    }
}

// Test Case 2: Fetch Reservations
function testFetchReservations($conn) {
    echo "Test Case 2: Fetch Reservations\n";

    $reservations = fetchReservations();

    if (!empty($reservations)) {
        echo "Fetched " . count($reservations) . " reservations.\n";
        foreach ($reservations as $reservation) {
            print_r($reservation);
        }
    } else {
        echo "No reservations found.\n";
    }
}

// Test Case 3: Fetch Reservations for a Specific User
function testFetchUserReservations($conn) {
    echo "Test Case 3: Fetch Reservations for a Specific User\n";

    $user_id = 1; // Replace with a valid user_id
    $reservations = fetchReservations($user_id);

    if (!empty($reservations)) {
        echo "Fetched " . count($reservations) . " reservations for user_id $user_id.\n";
        foreach ($reservations as $reservation) {
            print_r($reservation);
        }
    } else {
        echo "No reservations found for user_id $user_id.\n";
    }
}

// Test Case 4: Delete Reservation
function testDeleteReservation($conn) {
    echo "Test Case 4: Delete Reservation\n";

    $reservation_id = 1; // Replace with a valid reservation_id from the reservations table

    $result = deleteReservation($reservation_id);

    if ($result) {
        echo "Reservation deleted successfully.\n";
    } else {
        echo "Failed to delete reservation.\n";
    }
}

// Run Tests
testCreateReservation($conn);
testFetchReservations($conn);
testFetchUserReservations($conn);
testDeleteReservation($conn);

?>
