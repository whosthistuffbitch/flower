<?php
session_start();
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            // --- HANDLE "REMEMBER ME" ---
            if (isset($_POST['remember_me'])) {
                
                $selector = bin2hex(random_bytes(16));
                $token = bin2hex(random_bytes(32));
                
                $expires = new DateTime('+30 days');
                $hashed_token = password_hash($token, PASSWORD_DEFAULT);
                
                $sql = "INSERT INTO auth_tokens (user_id, selector, token, expires) VALUES (?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$user['id'], $selector, $hashed_token, $expires->format('Y-m-d H:i:s')]);
                
                setcookie('remember_me', $selector . ':' . $token, $expires->getTimestamp(), '/');
            }
            
            header('Location: ../index.php');
            exit();

        } else {
            $_SESSION['message'] = "Invalid username or password.";
            header('Location: ../login.php');
            exit();
        }

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>