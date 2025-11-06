<?php
  // This 'include' pulls in the header.php file
  // (which also starts the session!)
  include 'includes/header.php'; 
?>

  <div class="row">
    <div class="col-12 text-center mb-4">
      <h1 class="display-4">Contact Us</h1>
      <p class="fs-5">We'd love to hear from you! Send us a message.</p>
    </div>

    <div class="col-md-6 offset-md-3">

      <?php
        // Check if a success message exists in the session
        if (isset($_SESSION['message'])) {
            // If it does, display it in an alert box
            // We use the "alert-success" class (from Bootstrap) to make it green
            echo '<div class="alert" style="background-color: #d1e7dd; color: #0f5132; border-color: #badbcc; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">';
            echo htmlspecialchars($_SESSION['message']);
            echo '</div>';
            
            // IMPORTANT: Unset the message so it doesn't show again
            // on the next page refresh.
            unset($_SESSION['message']);
        }
      ?>

      <form action="logic/handle_contact.php" method="POST">
        
        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Send Message</button>

      </form>
    </div>
    
  </div> <?php
  // This 'include' pulls in the footer.php file
?>