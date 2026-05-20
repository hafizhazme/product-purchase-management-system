<?php
include('config.php');

function createProduct($name, $description, $price, $image, $category) {
    global $conn; // Assuming $conn is the database connection object

    // Validation
    if (empty($name) || empty($description) || empty($price) || empty($image) || empty($category)) {
        echo "All fields must be filled!";
        return;
    }

    if (!is_numeric($price) || $price <= 0) {
        echo "Price must be a positive number!";
        return;
    }

    // Validate image URL (check if it's a valid URL or a file path)
    if (!filter_var($image, FILTER_VALIDATE_URL) && !file_exists($image)) {
        echo "Invalid image URL or file path!";
        return;
    }

    // Assuming categories are predefined or in the database
    $validCategories = ['Electronics', 'Furniture', 'Clothing'];  // Example categories
    if (!in_array($category, $validCategories)) {
        echo "Invalid category!";
        return;
    }

    // Prepare SQL statement
    $sql = "INSERT INTO products (name, description, price, image, category, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameters to prevent SQL injection
    $stmt->bind_param("ssdss", $name, $description, $price, $image, $category);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Product added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    // Close the statement
    $stmt->close();
}


function deleteProduct($product_id) {
    global $conn; // Assuming $conn is the database connection object
    
    // Prepare SQL statement to delete the product
    $sql = "DELETE FROM products WHERE product_id = ?";
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameter
    $stmt->bind_param("i", $product_id);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Product deleted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    // Close the statement
    $stmt->close();
}

function getProduct($product_id = null) {
    global $conn; // Assuming $conn is the database connection object
    
    if ($product_id) {
        // Fetch a specific product by ID
        $sql = "SELECT * FROM products WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id); // "i" means integer
    } else {
        // Fetch all products
        $sql = "SELECT * FROM products";
        $stmt = $conn->prepare($sql);
    }
    
    // Execute the statement
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    
    // Fetch all products as an associative array
    $products = $result->fetch_all(MYSQLI_ASSOC);
    
    // If a product_id is provided, fetch a single product
    if ($product_id) {
        // Fetch the first row if it exists
        $product = $result->fetch_assoc();
        return $product ? $product : []; // Return an empty array if no product is found
    }

    // Return the result for all products
    return $products;
    
    // Close the statement
    $stmt->close();
}



function updateProduct($product_id, $name, $description, $price, $image, $category) {
    global $conn; // Assuming $conn is the database connection object
    
    // Prepare SQL statement to update product
    $sql = "UPDATE products 
            SET name = ?, description = ?, price = ?, image = ?, category = ? 
            WHERE product_id = ?";
    
    // Prepare statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameters
    $stmt->bind_param("ssdssi", $name, $description, $price, $image, $category, $product_id);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Product updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    // Close the statement
    $stmt->close();
}

