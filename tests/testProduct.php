<?php
// Include the necessary files
include('../config.php');
include('../productFunction.php');

echo "Testing Product Functions:\n";

// Clean up test data before running the tests
function cleanUpTestData($conn) {
    echo "Cleaning up test data...\n";
    // Delete all test products (optional: filter by a specific category if needed)
    $sql = "DELETE FROM products WHERE name = 'Test Product'";
    if ($conn->query($sql)) {
        echo "Test data cleaned up successfully.\n";
    } else {
        echo "Error cleaning up test data: " . $conn->error . "\n";
    }
}

// Test Case 1: Create Product
function testCreateProduct($conn) {
    echo "Test Case 1: Create Product\n";

    $name = "Test Product";
    $description = "A product for testing purposes.";
    $price = 19.99;
    $image = "http://example.com/product.jpg"; // Or use an actual file path
    $category = "Electronics"; // Assuming valid categories are predefined

    // Call the function to create a product
    createProduct($name, $description, $price, $image, $category);
}

// Test Case 2: Get Products
function testGetProducts($conn) {
    echo "Test Case 2: Get Products\n";

    // Fetch all products
    $products = getProduct();

    if (count($products) > 0) {
        echo "Fetched " . count($products) . " products.\n";
        print_r($products);
    } else {
        echo "No products found.\n";
    }

    // Fetch a single product by ID
    $product_id = 8; // Assuming this is the ID of the product created earlier
    $product = getProduct($product_id);
if ($product) {
    echo "Fetched product:\n";
    print_r($product);
} else {
    echo "No product found with ID: $product_id\n";
}
  
}




// Test Case 3: Update Product
function testUpdateProduct($conn) {
    echo "Test Case 3: Update Product\n";

    // Assuming product_id 8 exists (replace with an actual product ID)
    $product_id = 8;
    $name = "Updated Product Name";
    $description = "Updated description for the product.";
    $price = 29.99;
    $image = "http://example.com/updated_product.jpg";
    $category = "Furniture"; // Example valid category

    updateProduct($product_id, $name, $description, $price, $image, $category);
}

// Test Case 4: Delete Product
function testDeleteProduct($conn) {
    echo "Test Case 4: Delete Product\n";

    // Assuming product_id 8 exists (replace with an actual product ID)
    $product_id = 8;

    // Call the function to delete the product
    deleteProduct($product_id);
}

// Run tests
cleanUpTestData($conn); // Clean up test data before running tests
testCreateProduct($conn); // Test product creation
testGetProducts($conn); // Fetch and display products
testUpdateProduct($conn); // Update product
testDeleteProduct($conn); // Delete product
testGetProducts($conn); // Fetch products again after deletion
?>

