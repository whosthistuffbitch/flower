<?php
// Start the session so we can access it
session_start();

// --- NEW: DELETE THE "REMEMBER ME" COOKIE ---
// We do this by setting its expiration date to the past.
if (isset($_COOKIE['remember_me'])) {
    // Delete the cookie
    setcookie('remember_me', '', time() - 3600, '/');
    
    // Also, delete the token from the database
    // We don't want old, unused tokens filling up our table
    include '../includes/db.php';
    list($selector, $token) = explode(':', $_COOKIE['remember_me']);
    $sql = "DELETE FROM auth_tokens WHERE selector = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$selector]);
}

// --- DESTROY THE SESSION ---
// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the homepage
header('Location: ../index.php');
exit();
?>