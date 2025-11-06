<?php
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "You must log in to access this page.";
    header('Location: ../login.php');
    exit();
}

// Check if the user is an admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    $_SESSION['message'] = "You do not have permission to access this page.";
    header('Location: ../index.php');
    exit();
}
?>