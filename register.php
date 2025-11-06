<?php
  include 'includes/header.php'; 
?>

<div class="container my-5">
  <div class="row">
    <div class="col-md-6 offset-md-3">
      <h1 class="display-4 text-center mb-4">Create Admin Account</h1>
      
      <form action="logic/handle_register.php" method="POST">
        
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="is_admin" value="1" id="isAdminCheck">
          <label class="form-check-label" for="isAdminCheck">
            Make this user an Admin
          </label>
        </div>

        <button type="submit" class="btn btn-primary">Register</button>

      </form>
    </div>
  </div>
</div>

<?php
  include 'includes/footer.php'; 
?>