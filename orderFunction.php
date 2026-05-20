<?php
// Include the database connection
include('config.php');

// Function to create an order
function createOrder($user_id, $order_items) {
    global $conn; // Use the global $conn for the database connection

    // Validate that user ID exists in the database
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        echo "User ID does not exist!";
        return false;
    }

    // Calculate the total price of the order
    $total_price = 0;
    foreach ($order_items as $item) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        // Validate that product ID exists and fetch the product price
        $sql = "SELECT price FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            echo "Product ID $product_id does not exist!";
            return false;
        }

        $product = $result->fetch_assoc();
        $total_price += $product['price'] * $quantity;
    }

    // Insert order data into the orders table
    $sql = "INSERT INTO orders (user_id, total_price, order_date, status) VALUES (?, ?, NOW(), 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("id", $user_id, $total_price);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Insert each item into the order_items table
        foreach ($order_items as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];

            // Get product price again for accurate entry
            $sql = "SELECT price FROM products WHERE product_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $price = $product['price'];

            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmt->execute();
        }

        return true; // Order created successfully
    } else {
        echo "Error: " . $stmt->error;
        return false;
    }
}

// Function to fetch all orders
function fetchOrders() {
    global $conn;
    $sql = "SELECT * FROM orders";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to fetch orders for a specific user
function fetchUserOrders($user_id) {
    global $conn;
    $sql = "SELECT * FROM orders WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to fetch order details (including items) by order ID
function fetchOrderDetails($order_id) {
    global $conn;
    $sql = "SELECT oi.order_item_id, oi.order_id, oi.product_id, oi.quantity, oi.price, p.product_name
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            WHERE oi.order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to delete an order and its items
function deleteOrder($order_id) {
    global $conn;

    // Delete from order_items table first to maintain database integrity
    $sql = "DELETE FROM order_items WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    // Delete from orders table
    $sql = "DELETE FROM orders WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        return true;
    } else {
        echo "Error: " . $stmt->error;
        return false;
    }
}
?>
