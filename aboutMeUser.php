<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>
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
            <li><a href="userHome.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="browseMenu.php"><i class="fas fa-utensils"></i> Menu</a></li>
            <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
            <li><a href="orderHistory.php"><i class="fas fa-history"></i> Order History</a></li>
            <li><a href="reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
            <li><a href="userSettings.php"><i class="fas fa-user"></i> Profile Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
    <footer>
        <p>&copy; <a href="aboutMeUser.php" style="text-decoration: none; color: inherit;">pais 2024</a></p>
    </footer>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>About Author</h2>
        
        <!-- Profile Card Section -->
        <div class="profile-card">
            <div class="profile-img-container">
                <img src="logo.png" alt="Profile Picture" class="profile-img" style="max-width: 150px; border-radius: 50%;">
            </div>
            <div class="profile-details">
                <p><strong>Name:</strong> [Your Name]</p>
                <p><strong>Matric Number:</strong> [Your Matric Number]</p>
                <p><strong>Email:</strong> [Your Email]</p>
            </div>
        </div>

        <!-- Daily Quote Section -->
        <div class="quote-section">
            <blockquote style="font-style: italic; margin-top: 20px; text-align: center;">
                "saya suka ayam goreng"
            </blockquote>
        </div>
    </div>

</body>
</html>
