<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once 'config.php';

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

try {
    // Get the input data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    
    // Validate inputs
    if (empty($name)) {
        throw new Exception("Product name is required");
    }
    
    if ($price <= 0) {
        throw new Exception("Price must be greater than 0");
    }
    
    if ($quantity < 0) {
        throw new Exception("Quantity cannot be negative");
    }
    
    // Insert product into database
    $sql = "INSERT INTO products (name, price, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("sdi", $name, $price, $quantity);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $productId = $stmt->insert_id;
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added successfully',
        'id' => $productId
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();
?>
