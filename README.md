# 🛒 Mini E-Commerce (AJAX + PHP)

A simple mini e-commerce project built using PHP, MySQL, jQuery AJAX,
and Bootstrap. This project demonstrates product management with image
upload, duplicate checking, and dynamic UI updates using AJAX.

------------------------------------------------------------------------

## 🚀 Features

-   Add Product using AJAX (FormData)
-   Server-side validation
-   Duplicate product name check
-   Image upload handling
-   Toast message notifications
-   Category-wise product management
-   Slug generation for SEO-friendly URLs
-   MySQL relational database with foreign keys

------------------------------------------------------------------------

## 🛠️ Tech Stack

-   PHP (Core PHP)
-   MySQL
-   jQuery (AJAX)
-   Bootstrap
-   HTML5 & CSS3

------------------------------------------------------------------------

## 📂 Project Structure

mini_ecommerce/ │ ├── admin/ │ ├── addProduct.php │ ├──
addProductQuery.php │ ├── uploads/ │ └── products/ │ ├── assets/ │ ├──
css/ │ ├── js/ │ ├── config/ │ └── database.php │ └── mini_ecommerce.sql

------------------------------------------------------------------------

## ⚙️ Installation Guide

### 1️⃣ Clone the Repository

git clone https://github.com/your-username/mini_ecommerce.git

### 2️⃣ Move to XAMPP htdocs

C:/xampp/htdocs/

### 3️⃣ Import Database

-   Open phpMyAdmin
-   Create new database: mini_ecommerce
-   Import mini_ecommerce.sql

### 4️⃣ Configure Database

Edit config/database.php:

\$host = "localhost"; \$user = "root"; \$password = ""; \$database
="mini_ecommerce";

### 5️⃣ Run Project

http://localhost/mini_ecommerce

------------------------------------------------------------------------

## 📌 AJAX Flow (Product Add)

1.  Form submit via jQuery AJAX
2.  Data sent using FormData (multipart)
3.  Server validates input
4.  Duplicate check
5.  Insert into database
6.  Move uploaded image to /uploads/products
7.  Return JSON response
8.  Toast message display

------------------------------------------------------------------------

## 📖 Database Structure

Main Tables: - categories - products

Products Table: - id (PK) - category_id (FK) - name - slug (unique) -
description - price - stock - image - created_at

------------------------------------------------------------------------

## 👨‍💻 Author

Developed by Dixit Deshani

------------------------------------------------------------------------

## ⭐ Future Improvements

-   Cart system
-   Checkout system
-   User authentication
-   Admin dashboard
-   Pagination
-   Search & Filter
