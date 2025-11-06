<?php
// Start the session!
session_start();

// STEP 1: Include your database connection
include '../includes/db.php'; 

// Check if a 'cart' array exists in the session. If not, create it.
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Check if a product ID was sent
if (isset($_GET['id'])) {
    
    $product_id = $_GET['id'];
    
    // --- Check if product is already in cart ---
    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            // Product is already in cart, just increase quantity
            $_SESSION['cart'][$key]['quantity']++;
            $found = true;
            break;
        }
    }

    // --- If not found, add it as a new item ---
    if (!$found) {
        // STEP 2: Find the product in the DATABASE
        // We use a "prepared statement" (?) to prevent SQL injection
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        
        // Fetch the product
        $product = $stmt->fetch();

        // If the product was found in the database
        if ($product) {
            // Create a cart item array
            $cart_item = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1 // Start with quantity of 1
            ];
            
            // Add the new item to the session cart
            $_SESSION['cart'][] = $cart_item;
        }
    }
}

// After adding, send the user back to the product page
header('Location: ../product.php');
exit(); // Always use exit() after a header redirect

?>