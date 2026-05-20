<?php
// Include the database connection
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image_path = "";

    // Handle the uploaded file
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "img/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        
        // Check if the file is a valid image
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $valid_extensions = ["jpg", "jpeg", "png", "gif"];
        if (in_array($imageFileType, $valid_extensions)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = basename($target_file); // Save only the file name in the database
            } else {
                echo "Error uploading the file.";
                exit;
            }
        } else {
            echo "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
            exit;
        }
    }

    // Insert product data into the database
    $sql = "INSERT INTO products (name, price, category, image, created_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdss", $name, $price, $category, $image_path);

    if ($stmt->execute()) {
        header("Location: manageProduct.php");
        exit;
    } else {
        echo "Error adding product: " . $conn->error;
    }
}
?>
