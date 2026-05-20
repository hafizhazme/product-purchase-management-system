<?php
include('db_connection.php');
include('productFunctions.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];

    // Call the deleteProduct function
    deleteProduct($product_id);
}
?>
