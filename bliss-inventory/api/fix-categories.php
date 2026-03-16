<?php
require_once 'config.php';
$result = $conn->query("UPDATE products SET category='processors' WHERE category='0' OR category=0");
if ($result) {
    echo "Updated rows: " . $conn->affected_rows . "\n";
} else {
    echo "Error: " . $conn->error . "\n";
}
$conn->close();
