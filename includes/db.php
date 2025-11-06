<?php
// Database connection settings
$host = 'localhost';
$dbname = 'flora_db';
$username = 'root';
$password = ''; // XAMPP's default password is an empty string

try {
    // This is the line that connects to your database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // This line is very helpful. It tells the database to show
    // you any errors, which makes fixing problems much easier.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // If the connection fails, stop the website
    // and show the error message.
    die("Could not connect to the database $dbname :" . $e->getMessage());
}
?>