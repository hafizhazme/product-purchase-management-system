<?php
include('config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'])) {
    $cart_id = intval($_POST['cart_id']);

    // Ensure the user is logged in
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];

        // Delete the item from the cart table
        $sql = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $cart_id, $user_id);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Item removed from the cart.";
        } else {
            $_SESSION['error'] = "Failed to remove item from the cart.";
        }

        $stmt->close();
    }
}

header("Location: cart.php");
exit;
?>
