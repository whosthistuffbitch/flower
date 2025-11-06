<?php
  // This 'include' pulls in the header.php file (which starts the session)
  include '../includes/header.php'; 
  
  // This 'include' checks if the user is a logged-in admin.
  // It will kick them out if they are not.
  include 'admin_guard.php'; 
  
  // This 'include' connects to the database ($pdo)
  include '../includes/db.php'; 

  // Check if the form was submitted (i.e., if the request method is "POST")
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      
      // Get the data from the form
      $name = $_POST['name'];
      $price = $_POST['price'];
      $image = $_POST['image']; // For now, we just type the image filename

      // Create the SQL query to insert the new product
      // We use placeholders (?) to prevent SQL injection
      $sql = "INSERT INTO products (name, price, image) VALUES (?, ?, ?)";
      
      // Prepare and execute the query
      $stmt = $pdo->prepare($sql);
      $stmt->execute([$name, $price, $image]);
      
      // Redirect back to the admin dashboard
      header('Location: index.php');
      exit();
  }
  
  // If the script gets here, it means the request was NOT "POST",
  // so we just show the HTML form below.
?>

<div class="container my-5">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <h1 class="display-4 mb-4">Add New Product</h1>
      
      <form action="add_product.php" method="POST">
        
        <div class="mb-3">
          <label for="name" class="form-label">Product Name</label>
          <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="mb-3">
          <label for="price" class="form-label">Price</label>
          <input type="text" class="form-control" id="price" name="price" placeholder="e.g., 29.99" required>
        </div>

        <div class="mb-3">
          <label for="image" class="form-label">Image Filename</label>
          <input type="text" class="form-control" id="image" name="image" placeholder="e.g., roses-new.jpg" required>
          <div class="form-text">
            For now, just type the filename. The image must be uploaded to the 'assets/images/' folder manually.
          </div>
        </div>

        <button type="submit" class="btn btn-primary">Add Product</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>

      </form>
    </div>
  </div>
</div>

<?php
  // Include the footer
  include '../includes/footer.php'; 
?>