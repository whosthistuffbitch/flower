<?php
// Include the database connection
include '../includes/db.php'; 

// 1. Get the ID of the product to delete from the URL
if (isset($_GET['id'])) {
    
    $id = $_GET['id'];

    // 2. Create the SQL DELETE query
    $sql = "DELETE FROM products WHERE id = ?";
    
    // 3. Prepare and execute the query
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
}

// 4. Redirect back to the admin dashboard
header('Location: index.php');
exit(); // Always exit after a redirect

?>