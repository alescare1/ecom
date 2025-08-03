<?php
// ecommerce/cart_action.php
session_start();
require_once 'includes/db.php';

header('Content-Type: application/json');

// Simulate user session
if(!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // For demo purposes
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action'])) {
    if ($_GET['action'] == 'count') {
        // Get cart count
        $stmt = $conn->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $count = $result->fetch_assoc()['count'] ?? 0;
        
        echo json_encode($count);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($action == 'add') {
        // Check if product already in cart
        $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $userId, $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update quantity
            $row = $result->fetch_assoc();
            $newQty = $row['quantity'] + 1;
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->bind_param("ii", $newQty, $row['id']);
        } else {
            // Add new item
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $stmt->bind_param("ii", $userId, $productId);
        }
        
        if ($stmt->execute()) {
            // Get updated cart count
            $stmt = $conn->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $count = $result->fetch_assoc()['count'] ?? 0;
            
            echo json_encode(['success' => true, 'cart_count' => $count]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding to cart']);
        }
    }
    elseif ($action == 'update') {
        $change = intval($_POST['change']);
        
        // Get current quantity
        $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $userId, $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $newQty = $row['quantity'] + $change;
            
            if ($newQty <= 0) {
                // Remove item
                $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
                $stmt->bind_param("i", $row['id']);
            } else {
                // Update quantity
                $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $stmt->bind_param("ii", $newQty, $row['id']);
            }
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error updating cart']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Item not found']);
        }
    }
}

$conn->close();
?>