<?php
include('config.php');

// Create product
function createProduct($name, $description, $price, $image, $category) {
    global $conn;
    if (empty($name) || empty($description) || empty($price) || empty($image) || empty($category)) {
        echo "All fields must be filled!";
        return;
    }

    if (!is_numeric($price) || $price <= 0) {
        echo "Price must be a positive number!";
        return;
    }

    // Validate image file
    if (!filter_var($image, FILTER_VALIDATE_URL) && !file_exists($image)) {
        echo "Invalid image URL or file path!";
        return;
    }

    $validCategories = ['Electronics', 'Furniture', 'Clothing'];  // Example categories
    if (!in_array($category, $validCategories)) {
        echo "Invalid category!";
        return;
    }

    $sql = "INSERT INTO products (name, description, price, image, category, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters to prevent SQL injection
    $stmt->bind_param("ssdss", $name, $description, $price, $image, $category);
    
    if ($stmt->execute()) {
        echo "Product added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

// Delete Product
function deleteProduct($product_id) {
    global $conn;
    
    $sql = "DELETE FROM products WHERE product_id = ?";
    
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param("i", $product_id);
    
    if ($stmt->execute()) {
        echo "Product deleted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

// Fetch Product
function getProduct($product_id = null) {
    global $conn;
    if ($product_id) {
        $sql = "SELECT * FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
    } else {
        $sql = "SELECT * FROM products";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    
    $result = $stmt->get_result();
    
    $products = $result->fetch_all(MYSQLI_ASSOC);
    
    if ($product_id) {
        $product = $result->fetch_assoc();
        return $product ? $product : [];
    }

    return $products;
    
    $stmt->close();
}



function updateProduct($product_id, $name, $description, $price, $image, $category) {
    global $conn;
    
    $sql = "UPDATE products 
            SET name = ?, description = ?, price = ?, image = ?, category = ? 
            WHERE product_id = ?";
    
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param("ssdssi", $name, $description, $price, $image, $category, $product_id);
    
    if ($stmt->execute()) {
        echo "Product updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

