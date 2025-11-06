<?php
// Always start the session!
session_start();

// Check if the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get the form data (and sanitize it a bit)
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    /*
    * REAL WORLD:
    * This is where you would use a library like PHPMailer
    * to actually send the email.
    *
    * FOR LEARNING:
    * We will just pretend it sent successfully and set a success message.
    * The mail() function in XAMPP is very hard to configure.
    */
    
    // Set a success message in the session
    $_SESSION['message'] = "Thank you, $name! Your message has been sent.";

    // Redirect the user back to the contact page
    header('Location: ../contact.php');
    exit();

} else {
    // If someone tries to access this file directly, send them home
    header('Location: ../index.php');
    exit();
}
?>