# ExpiryTrack — Expiry Management System

A beginner-friendly Major Project 1 built with HTML, CSS, JavaScript, PHP and MySQL.

## Features
- Account registration and login
- Password hashing
- Add, view, edit and delete products (CRUD)
- Four categories: Groceries, Medicine, Household Products and Restaurants
- Dashboard counts for total, expired and expiring-within-7-days products
- Search and category filter
- User-specific product records
- Responsive layout and delete confirmation

## Requirements
- XAMPP (Apache + PHP + MySQL)
- A modern browser

## Setup in XAMPP
1. Copy the `ExpiryTrack` folder into `C:\\xampp\\htdocs\\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database.sql` from this folder, and click **Import/Go**.
   - Alternatively, open the SQL tab and run the contents of `database.sql`.
5. If your MySQL settings differ from the XAMPP defaults, update `db.php`. Default local XAMPP setup uses user `root` and an empty password.
6. Visit `http://localhost/ExpiryTrack/`.
7. Create an account and start adding products.

## CRUD mapping
- **Create:** `register.php`, `add_product.php`
- **Read:** `dashboard.php`
- **Update:** `edit_product.php`
- **Delete:** `delete_product.php` (POST request)

## Expiry status
- **Expired:** expiry date is before today's date.
- **Expiring soon:** expiry date is today or within the next 7 days.
- **Safe:** expiry date is more than 7 days away.

## Files
- `index.php` — login page
- `register.php` — account creation
- `dashboard.php` — dashboard, search, filter and product list
- `add_product.php` — add product form
- `edit_product.php` — update product form
- `delete_product.php` — delete handler
- `logout.php` — sign out
- `db.php` — PDO database connection and common helpers
- `style.css` — responsive styling
- `script.js` — delete confirmation and date validation
- `database.sql` — database and table schema

## Important notes
- This is a local academic project starter. Before putting it on a public server, add CSRF protection, HTTPS, rate limiting, and production-grade configuration.
- Medicine expiry tracking is an organisational aid only; follow the product label and consult a pharmacist/health professional when unsure.
