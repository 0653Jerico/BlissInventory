# Database Setup Guide for Bliss Inventory

## Prerequisites
- XAMPP is running (Apache and MySQL modules are active)

## Setup Instructions

### Step 1: Access the Database Setup Script
1. Make sure XAMPP is running with Apache and MySQL enabled
2. Navigate to your project folder through XAMPP's htdocs directory, or create a symbolic link
3. Open your browser and go to:
   ```
   http://localhost/bliss-inventory/api/setup-database.php
   ```
   (Adjust the path based on where your project is located in htdocs)

### Step 2: Automatic Database Creation
The setup script will:
- Create the `bliss_inventory` database if it doesn't exist
- Create the `products` table with the following structure:
  - `id` (INT, Primary Key, Auto Increment)
  - `name` (VARCHAR 255, Product name)
  - `price` (DECIMAL 10,2, Product price)
  - `created_at` (TIMESTAMP, Creation timestamp)
- Insert sample product data if the table is empty

### Step 3: Verify the Setup
After running the setup script, check if the products are loading:
1. Start your web server (if using live-server: `npm start` from the project directory)
2. Open `src/index.html` in your browser
3. The products should load from the database

## Database Credentials
The default configuration uses:
- **Host:** localhost
- **User:** root
- **Password:** (empty)
- **Database:** bliss_inventory
- **Port:** 3306

If your XAMPP MySQL credentials are different, update `api/config.php` accordingly.

## Adding Products to the Database

### Option 1: Using phpMyAdmin
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select the `bliss_inventory` database
3. Click on the `products` table
4. Click "Insert" and add new products

### Option 2: Running SQL Directly
Use this SQL query in phpMyAdmin's SQL tab or terminal:
```sql
INSERT INTO products (name, price) VALUES ('Product Name', 19.99);
```

## Database Connection Details
- **File:** `api/config.php` - Contains database connection configuration
- **API Endpoint:** `api/get-products.php` - Returns all products as JSON
- **Setup File:** `api/setup-database.php` - Creates database and tables

## Troubleshooting

**"Database connection failed" error:**
- Ensure MySQL is running in XAMPP
- Check that your credentials in `api/config.php` are correct
- Verify the database was created by checking phpMyAdmin

**Products not loading:**
- Open your browser's Developer Console (F12 → Console)
- Look for fetch errors
- Verify the file path in the fetch URL is correct relative to your index.html location

**File path issues:**
- The project should be placed in XAMPP's `htdocs` folder
- Adjust the fetch path in `src/scripts/main.js` if needed based on your directory structure

## Accessing Your Website

Once everything is set up:
1. Place your project in `htdocs` folder (usually `C:\xampp\htdocs\bliss-inventory`)
2. Access it via: `http://localhost/bliss-inventory/src/`
   - Or configure your web server to serve it on a specific domain

---

**Next Steps:**
- Once the database is set up and working, you can modify product names and prices directly in the database
- The website will automatically display the updated products
