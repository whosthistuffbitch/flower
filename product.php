<?php
  // This 'include' pulls in the header.php file
  include 'includes/header.php'; 
  
  // STEP 1: Include your new database connection "key"
  include 'includes/db.php'; 

  // STEP 2: Run a SQL query to get all products
  $stmt = $pdo->query("SELECT * FROM products");
  
  // $products now holds all the products from your database
  $products = $stmt->fetchAll(); 
?>

<div class="container my-5">
  <div class="row">
    <div class="col-12 text-center mb-5">
      <h1 class="display-4">Our Flowers</h1>
      <p class="fs-5">Browse our beautiful collection of hand-picked bouquets.</p>
    </div>

    <?php
      // STEP 3: Loop through the $products array from the database
      foreach ($products as $product) {
        
        echo '<div class="col-lg-4 col-md-6 mb-4">';
        echo '  <div class="product-card h-100">';
        
        // --- THIS IS THE LINE WITH THE CACHE BUSTER ---
        // It adds a random number to the end of the URL to trick the browser
echo ' <img src="assets/images/' . htmlspecialchars($product['image']) . '?v=' . time() . '" ...';        // ------------------------------------

        echo '    <div class="card-body d-flex flex-column">';
        echo '      <h5 class="card-title">' . htmlspecialchars($product['name']) . '</h5>';
        echo '      <p class="card-text text-muted">$' . number_format($product['price'], 2) . '</p>';
        echo '      <a href="logic/add_to_cart.php?id=' . $product['id'] . '" class="btn btn-primary mt-auto">Add to Cart</a>';
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
      }
    ?>
    
  </div> 
</div> 

<?php
  // This 'include' pulls in the footer.php file
  include 'includes/footer.php'; 
?>
