<?php
// Include the database connection
include('config.php');

// Start the session
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Get product_id from the query parameter
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manageProduct.php");
    exit;
}
$product_id = intval($_GET['id']);

// Fetch product details from the database
$sql = "SELECT * FROM products WHERE product_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Redirect if the product doesn't exist
if (!$product) {
    header("Location: manageProduct.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image = $product['image']; // Keep existing image by default

    // Handle file upload if a new image is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'img/';
        $file_name = basename($_FILES['image']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $target_file;
        } else {
            echo "Error uploading the file.";
            exit;
        }
    }

    // Update product details in the database
    $sql = "UPDATE products SET name = ?, price = ?, category = ?, image = ? WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdssi", $name, $price, $category, $image, $product_id);

    if ($stmt->execute()) {
        header("Location: manageProduct.php");
        exit;
    } else {
        echo "Error updating product details.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Header -->
    <header class="page-header">
        <img src="logo.png" alt="Ayam Goreng Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
        <span>"ayam goreng"</span>
    </header>

      <!-- Sidebar -->
      <div class="sidebar">
        <h3>Menu</h3>
        <ul>
            <li><a href="adminHome.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="manageUser.php"><i class="fas fa-users"></i> Manage User</a></li>
            <li><a href="manageProduct.php"><i class="fas fa-box"></i> Manage Product</a></li>
            <li><a href="adminReview.php"><i class="fas fa-comments"></i> Reviews</a></li>
            <li><a href="viewStatistics.php"><i class="fas fa-chart-bar"></i> View Statistics</a></li>
            <li><a href="adminSettings.php"><i class="fas fa-user"></i> Profile Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
        <footer>
            <p>&copy; <a href="aboutMeAdmin.php" style="text-decoration: none; color: inherit;">pais 2024</a></p>
        </footer>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>
        <a href="manageProduct.php" class="back-icon" style="margin-right: 10px; text-decoration: none;">
        <i class="fas fa-arrow-circle-left" style="font-size: 1em; color: #333;"></i>
        </a>
         Edit Product
        </h2>

        <div class="form-container">
        <?php if (!empty($product['image'])) { ?>
        <div style="text-align: center;">
            <img src="img/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image" style="width: 150px; height: auto; border-radius: 10px; margin-bottom: 15px;">
        </div>
        <?php } ?>
        <form method="POST" action="editProduct.php?id=<?php echo $product_id; ?>" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required />

        <label for="price">Price:</label>
        <input type="text" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required />

        <label for="category">Category:</label>
        <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required />

        <label for="image">Image:</label>
        <input type="file" id="image" name="image" />

        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>" />
        <input type="submit" value="Update Product" />
        </form>
        </div>

        </div>
    </div>
</body>
</html>
