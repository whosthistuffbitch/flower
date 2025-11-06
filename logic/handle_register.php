<?php
// Include the database connection
include '../includes/db.php'; 

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Check if the 'is_admin' checkbox was ticked
    // if (isset($_POST['is_admin']) && $_POST['is_admin'] == '1') {
    //   $is_admin = 1;
    // } else {
    //   $is_admin = 0;
    // }
    
    // A shorter way to write the check above
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;


    // --- PASSWORD SECURITY ---
    // Never store a plain-text password!
    // We use password_hash() to create a secure, un-decryptable hash.
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);


    // --- SAVE TO DATABASE ---
    try {
        // Create the SQL query
        $sql = "INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        
        // Execute the query, saving the HASHED password
        $stmt->execute([$username, $email, $hashed_password, $is_admin]);
        
        // Redirect to the login page with a success message
        session_start();
        $_SESSION['message'] = "Registration successful! You can now log in.";
        header('Location: ../login.php');
        exit();

    } catch (PDOException $e) {
        // Handle errors (like duplicate username)
        if ($e->errorInfo[1] == 1062) {
            die("Error: This username or email already exists.");
        } else {
            die("Error: " . $e->getMessage());
        }
    }
}
?>