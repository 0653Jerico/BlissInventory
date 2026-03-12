<?php
// Database repair script to fix null ID issue
$host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'bliss_inventory';
$db_port = 3306;

// Create connection
$conn = new mysqli($host, $db_user, $db_password, $db_name, $db_port);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "<h2>Database Repair Script</h2>";

try {
    // Step 1: Drop the existing products table
    echo "<p>Step 1: Dropping existing products table...</p>";
    $sql = "DROP TABLE IF EXISTS products";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Dropped existing table.<br>";
    } else {
        throw new Exception("Error dropping table: " . $conn->error);
    }

    // Step 2: Create the products table with correct structure
    echo "<p>Step 2: Creating products table with correct structure...</p>";
    $sql = "CREATE TABLE products (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        quantity INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "✓ Created products table with AUTO_INCREMENT.<br>";
    } else {
        throw new Exception("Error creating table: " . $conn->error);
    }

    // Step 3: Insert sample data
    echo "<p>Step 3: Inserting sample products...</p>";
    $sample_data = [
        ['Product 1', 10.00, 50],
        ['Product 2', 15.00, 30],
        ['Product 3', 20.00, 25],
        ['Product 4', 25.00, 40],
        ['Product 5', 30.00, 15]
    ];

    $inserted = 0;
    foreach ($sample_data as $data) {
        $name = $conn->real_escape_string($data[0]);
        $price = $data[1];
        $quantity = $data[2];
        $sql = "INSERT INTO products (name, price, quantity) VALUES ('$name', $price, $quantity)";
        if ($conn->query($sql)) {
            $inserted++;
        } else {
            throw new Exception("Error inserting data: " . $conn->error);
        }
    }
    echo "✓ Inserted $inserted sample products.<br>";

    // Step 4: Verify the data
    echo "<p>Step 4: Verifying data...</p>";
    $result = $conn->query("SELECT * FROM products ORDER BY id ASC");
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Product Name</th><th>Price</th><th>Quantity</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>₱" . number_format($row['price'], 2) . "</td>";
            echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<p style='color: green;'><strong>✓ Database repair complete! All product IDs are now properly set.</strong></p>";
    } else {
        throw new Exception("Error verifying data");
    }

    echo "<p><a href='../../src/index.html'>Click here to go back to the application</a></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error: " . htmlspecialchars($e->getMessage()) . "</strong></p>";
}

$conn->close();
?>
