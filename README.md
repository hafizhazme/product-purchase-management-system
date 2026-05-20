# PPMS - Product Purchase & Management System

A web-based Product Purchase & Management System (PPMS) built using vanilla PHP, MySQL, and CSS. The application is structured around a food ordering workflow ("Ayam Goreng" menu) and features separate, fully-featured user and administrator dashboards.

---

## Features

### User Portal
- **Interactive Menu:** Browse food items (e.g., Ayam Goreng, Nasi Goreng, Mi Goreng) with pricing and descriptions.
- **Shopping Cart:** Add items to cart, adjust quantities, and remove items dynamically.
- **Secure Checkout:** Finalize and place orders.
- **Order History:** Keep track of past orders and invoices.
- **Reviews & Ratings:** Submit ratings and comments on products.
- **Account Settings:** Update username, email, and change password securely.

### Admin Portal
- **Dashboard Statistics:** View quick statistics on users, products, sales, and reviews.
- **User Management:** Create, update, view, and delete user accounts.
- **Product Management:** Add new menu items, edit existing ones (name, description, price, category, image), and delete products.
- **Review Moderation:** View and moderate customer reviews.
- **Admin Settings:** Manage administrator profile settings.

---

## Technology Stack
- **Backend:** PHP
- **Frontend:** HTML5, CSS3, JavaScript (using FontAwesome for icons)
- **Database:** MySQL

---

## Installation & Setup

Follow these steps to run the application locally on your computer:

### Prerequisites
Make sure you have a local web server environment installed:
- [Laragon](https://laragon.org/) (Recommended), [XAMPP](https://www.apachefriends.org/), or [WampServer](https://www.wampserver.com/).
- Git (optional, for cloning).

### Steps
1. **Clone or Download the Project:**
   Clone the repository to your local web server's root directory (e.g., `C:/laragon/www/` or `C:/xampp/htdocs/`):
   ```bash
   git clone https://github.com/hafizhazme/product-purchase-management-system.git
   ```

2. **Set Up the Database:**
   - Open your local database manager (e.g., phpMyAdmin, HeidiSQL).
   - Create a new database named `ppms`.
   - Import the database structure by running the SQL queries found in [database.sql](database.sql).

3. **Configure Database Connection:**
   - Locate the [config.php.example](config.php.example) file.
   - Rename it to `config.php` (this file is ignored by Git to keep your credentials safe).
   - Open `config.php` and fill in your local database credentials:
     ```php
     $host = "localhost";
     $user = "root";
     $password = ""; // your local db password
     $database = "ppms";
     ```

4. **Run the Application:**
   - Start your local Apache/MySQL server.
   - Open your browser and navigate to `http://localhost/product-purchase-management-system/login.php`.
   - Log in using an existing account or register a new one.

---

## 📄 License
This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
