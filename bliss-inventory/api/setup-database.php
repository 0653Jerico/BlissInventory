<?php
// Database setup script
$host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_port = 3306;

// Create connection without selecting a database
$conn = new mysqli($host, $db_user, $db_password, '', $db_port);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS bliss_inventory";
if ($conn->query($sql) === TRUE) {
    echo "Database 'bliss_inventory' created successfully or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db('bliss_inventory');

// Create products table
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT DEFAULT 0,
    category VARCHAR(255) NOT NULL DEFAULT 'Misc',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'products' created successfully or already exists.<br>";
} else {
    die("Error creating table: " . $conn->error);
}

// Ensure category column exists
$checkCategory = $conn->query("SHOW COLUMNS FROM products LIKE 'category'");
if (!$checkCategory || $checkCategory->num_rows === 0) {
    $alter = "ALTER TABLE products ADD COLUMN category VARCHAR(255) NOT NULL DEFAULT 'Misc'";
    if ($conn->query($alter) === TRUE) {
        echo "Added missing 'category' column to 'products' table.<br>";
    } else {
        die("Error adding category column: " . $conn->error);
    }
}

// Insert sample data if table is empty
$check = $conn->query("SELECT COUNT(*) as count FROM products");
$row = $check->fetch_assoc();

if ($row['count'] == 0) {
    $sample_data = [
        ['Product 1', 10.00, 50, 'Processors'],
        ['Product 2', 15.00, 30, 'Memory/RAM'],
        ['Product 3', 20.00, 25, 'Graphics card/Video card'],
        ['Product 4', 25.00, 40, 'Monitor'],
        ['Product 5', 30.00, 15, 'Power supply']
    ];

    foreach ($sample_data as $data) {
        $name = $conn->real_escape_string($data[0]);
        $price = $data[1];
        $quantity = $data[2];
        $category = $conn->real_escape_string($data[3]);
        $sql = "INSERT INTO products (name, price, quantity, category) VALUES ('$name', $price, $quantity, '$category')";
        if (!$conn->query($sql)) {
            echo "Error inserting data: " . $conn->error . "<br>";
        }
    }
    echo "Sample products inserted successfully.<br>";
} else {
    echo "Database already contains products, skipping sample data insertion.<br>";
}

echo "<p><strong>Database setup complete!</strong> You can now run the website.</p>";

$conn->close();
?>
