<?php
// Include the database and header
include '../includes/db.php'; 
include '../includes/header.php'; 

// 1. Get the ID of the product to edit from the URL
$id = $_GET['id'];

// 2. Check if the form was submitted (POST request)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- UPDATE LOGIC ---
    
    // Get the new data from the form
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    // Create the SQL UPDATE query
    $sql = "UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?";
    
    // Prepare and execute the query
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $price, $image, $id]);
    
    // Redirect back to the admin dashboard
    header('Location: index.php');
    exit();

} else {
    
    // --- FETCH LOGIC (GET request) ---
    
    // If the form was NOT submitted, get the product's current data
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $product = $stmt->fetch(); // Get the product details
}
?>

<div class="container my-5">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <h1 class="display-4 mb-4">Edit Product (ID: <?php echo htmlspecialchars($product['id']); ?>)</h1>
      
      <form action="edit_product.php?id=<?php echo htmlspecialchars($product['id']); ?>" method="POST">
        
        <div class="mb-3">
          <label for="name" class="form-label">Product Name</label>
          <input type="text" class="form-control" id="name" name="name" 
                 value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>

        <div class="mb-3">
          <label for="price" class="form-label">Price</label>
          <input type="text" class="form-control" id="price" name="price" 
                 value="<?php echo htmlspecialchars($product['price']); ?>" required>
        </div>

        <div class="mb-3">
          <label for="image" class="form-label">Image Filename</label>
          <input type="text" class="form-control" id="image" name="image" 
                 value="<?php echo htmlspecialchars($product['image']); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>

      </form>
    </div>
  </div>
</div>

<?php
  // Include the footer
  include '../includes/footer.php'; 
?>