<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once 'config.php';

try {
    // Check if quantity column exists
    $checkColumn = $conn->query("SHOW COLUMNS FROM products LIKE 'quantity'");
    $hasQuantity = ($checkColumn && $checkColumn->num_rows > 0);
    
    // Select columns based on whether quantity column exists
    if ($hasQuantity) {
        $sql = "SELECT id, name, price, quantity FROM products ORDER BY id ASC";
    } else {
        $sql = "SELECT id, name, price, 0 as quantity FROM products ORDER BY id ASC";
    }
    
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'quantity' => (int)$row['quantity']
        ];
    }

    echo json_encode(['success' => true, 'data' => $products]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();
?>
