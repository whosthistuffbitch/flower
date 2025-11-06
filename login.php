

<?php
// Use __DIR__ to guarantee the path is correct from the root.
include __DIR__ . '/includes/header.php'; 
?>

<div class="container my-5">
  <div class="row">
    <div class="col-md-6 offset-md-3">
      <h1 class="display-4 text-center mb-4">Login</h1>
      
      <?php
        // Checks for the message set by handle_login.php or admin_guard.php
        if (isset($_SESSION['message'])) {
            // Displays a custom error/info alert box (using your aesthetic colors)
            echo '<div class="alert alert-info" role="alert" style="background-color: #f7e4e4; color: #b94242; border-color: #f7d5d5; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">';
            echo htmlspecialchars($_SESSION['message']);
            echo '</div>';
            unset($_SESSION['message']);
        }
      ?>

      <form action="logic/handle_login.php" method="POST">
        
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="remember_me" id="rememberMeCheck">
          <label class="form-check-label" for="rememberMeCheck">
            Remember Me
          </label>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
    

      </form>
    </div>
  </div>
</div>

<?php
  include 'includes/footer.php'; 
?>