# Veloura 🖤

**A luxury beauty & skincare e-commerce web application** built with PHP, MySQL, and a custom black & gold design system.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat&logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-Apache-FB7A24?style=flat&logo=xampp&logoColor=white)

---

## Features

- 🔐 **Role-based authentication** — Admin and Customer accounts
- 🛍️ **Product management** — Add, edit, soft-delete products with image upload
- 🖼️ **Product images** — Drag & drop upload with live preview (JPG, PNG, WEBP)
- 🛒 **Shopping cart** — Add items, update quantities, remove items
- 💳 **Checkout flow** — Review order and place
- 📊 **Admin dashboard** — Manage products, view all users, stats overview
- 🎨 **Custom design system** — Luxury black & gold UI via `veloura.css`

---

## Project Structure

```
veloura/
├── admin/
│   ├── dashboard.php     # Admin overview & product table
│   ├── create.php        # Add new product with image upload
│   ├── edit.php          # Edit product details & image
│   └── delete.php        # Soft delete product
├── user/
│   ├── cart.php          # Shopping cart
│   ├── checkout.php      # Order review & placement
│   ├── add_to_cart.php   # Add item handler
│   └── remove_from_cart.php
├── uploads/              # Product images (auto-created)
├── db.php                # Database connection
├── index.php             # Main shop page
├── login.php             # Sign in
├── register.php          # Create account
├── logout.php            # Sign out
├── delete.php            # Root-level delete handler
└── veloura.css           # Full design system
```

---

## Setup (Local)

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)

### Steps

**1. Clone the repo**
```bash
git clone https://github.com/YOUR_USERNAME/veloura.git
```

**2. Move to htdocs**
```
Copy the `veloura` folder into: C:\xampp\htdocs\  (or G:\xampp\htdocs\)
```

**3. Create the database**

Open `http://localhost/phpmyadmin` → create a new database named `veloura`

Then run this SQL:
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    is_deleted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES inventory(id) ON DELETE CASCADE
);
```

**4. Start XAMPP** → Start Apache & MySQL

**5. Open the app**
```
http://localhost/veloura/
```

**6. Register your first account**
Go to `http://localhost/veloura/register.php` and create an Admin account.

---

## Tech Stack

| Layer      | Technology           |
|------------|----------------------|
| Backend    | PHP 8.x              |
| Database   | MySQL via MySQLi     |
| Frontend   | HTML5, CSS3, JS      |
| Server     | Apache (XAMPP)       |
| Fonts      | Playfair Display, Jost (Google Fonts) |

---

## Screenshots

![Register](screenshots/register.png)
![Login](screenshots/login.png)
![Shop](screenshots/shop.png)
![Dashboard](screenshots/dashboard.png)
![Checkout](screenshots/checkout.png)
![Product Addition](screenshots/product.png)


---

## Author

Built by **Vaidehi Patel** — [LinkedIn](https://www.linkedin.com/in/vaidehi-patel0610) · [GitHub](https://github.com/Vaidehi106)



