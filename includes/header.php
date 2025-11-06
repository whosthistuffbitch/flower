<?php
// Start the session
session_start();

// --- NEW: AUTO-LOGIN VIA "REMEMBER ME" COOKIE ---

// Check if the user is NOT logged in AND a cookie exists
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    
    // Include the database connection (relative path from header.php)
    include 'db.php'; 

    // 1. Split the cookie into its two parts
    list($selector, $token) = explode(':', $_COOKIE['remember_me']);

    try {
        // 2. Find the token in the database using the selector
        $sql = "SELECT * FROM auth_tokens WHERE selector = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$selector]);
        
        $auth_token = $stmt->fetch();

        // 3. If a token was found and it has not expired
        if ($auth_token && new DateTime() < new DateTime($auth_token['expires'])) {
            
            // 4. Verify the secret token from the cookie against the hashed token in the database
            if (password_verify($token, $auth_token['token'])) {
                
                // --- SUCCESS! LOG THE USER IN ---
                
                // Find the user's details
                $sql_user = "SELECT * FROM users WHERE id = ?";
                $stmt_user = $pdo->prepare($sql_user);
                $stmt_user->execute([$auth_token['user_id']]);
                $user = $stmt_user->fetch();

                if ($user) {
                    // Set the session variables, just like in handle_login.php
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['is_admin'] = $user['is_admin'];
                }
            }
        }

    } catch (PDOException $e) {
        // Could log this error, but for now we just do nothing
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FLORA - Flower Shop</title>

  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
    crossorigin="anonymous"
  >

  <link 
    rel="stylesheet" 
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
  >

  <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<nav class="navbar navbar-expand-lg main-nav">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <span class="logo-icon"><i class="fas fa-seedling"></i></span>
      FLORA
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="product.php">Flowers</a>
        </li>
      
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
      </ul>

      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link nav-cart" href="cart.php">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count">
              <?php
                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                  echo count($_SESSION['cart']);
                } else {
                  echo '0';
                }
              ?>
            </span>
          </a>
        </li>
        
        <?php if (isset($_SESSION['user_id'])): ?>
          <?php if ($_SESSION['is_admin'] == 1): ?>
            <li class="nav-item">
              <a class="nav-link" href="admin/index.php">Admin Panel</a>
            </li>
          <?php endif; ?>

          <li class="nav-item">
            <a class="nav-link" href="logic/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
          </li>
          
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<main>