<?php
include('config.php');
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total_amount = 0;

try {
    $query = "
        SELECT c.product_id, c.quantity, p.price 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $cart_result = $stmt->get_result();

    if ($cart_result->num_rows > 0) {
        while ($cart_item = $cart_result->fetch_assoc()) {
            $total_amount += $cart_item['quantity'] * $cart_item['price'];
        }

        // Create new order
        $order_query = "INSERT INTO orders (user_id, total_price, order_date) VALUES (?, ?, NOW())";
        $order_stmt = $conn->prepare($order_query);
        $order_stmt->bind_param('id', $user_id, $total_amount);

        if ($order_stmt->execute()) {
            $order_id = $order_stmt->insert_id;

            // Insert order items
            $cart_result->data_seek(0);
            $details_query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $details_stmt = $conn->prepare($details_query);

            while ($cart_item = $cart_result->fetch_assoc()) {
                $details_stmt->bind_param(
                    'iiid',
                    $order_id,
                    $cart_item['product_id'],
                    $cart_item['quantity'],
                    $cart_item['price']
                );
                $details_stmt->execute();
            }

            // Clear user cart
            $clear_cart_query = "DELETE FROM cart WHERE user_id = ?";
            $clear_cart_stmt = $conn->prepare($clear_cart_query);
            $clear_cart_stmt->bind_param('i', $user_id);
            $clear_cart_stmt->execute();

            header("Location: orderHistory.php");
            exit();
        } else {
            throw new Exception("Failed to create order.");
        }
    } else {
        throw new Exception("Your cart is empty.");
    }
} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    header("Location: cart.php");
    exit();
}
?>
