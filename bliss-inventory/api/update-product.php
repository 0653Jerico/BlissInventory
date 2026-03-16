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
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    
    // Validate inputs
    if ($id <= 0) {
        throw new Exception("Invalid product ID");
    }
    
    if (empty($name)) {
        throw new Exception("Product name is required");
    }
    
    if ($price <= 0) {
        throw new Exception("Price must be greater than 0");
    }
    
    if ($quantity < 0) {
        throw new Exception("Quantity cannot be negative");
    }
    
    if (empty($category)) {
        throw new Exception("Product category is required");
    }
    
    // Update product in database
    $sql = "UPDATE products SET name = ?, price = ?, quantity = ?, category = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("sdisi", $name, $price, $quantity, $category, $id);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    // Check if any rows were affected
    if ($stmt->affected_rows === 0) {
        throw new Exception("Product not found");
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Product updated successfully'
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();
?>
