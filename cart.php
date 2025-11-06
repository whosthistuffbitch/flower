<?php
  // This 'include' pulls in the header.php file (which starts the session)
  include 'includes/header.php'; 
?>

<div class="container my-5">
  <div class="row">
    <div class="col-12 text-center mb-4">
      <h1 class="display-4">Your Shopping Cart</h1>
    </div>

    <div class="col-lg-10 offset-lg-1">
      
      <?php
        // Check if the cart session exists and is not empty
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
          
          $total_price = 0; // Initialize total price
      ?>

      <table class="table align-middle">
        <thead>
          <tr>
            <th scope="col" style="width: 15%;">Image</th>
            <th scope="col" style="width: 35%;">Product</th>
            <th scope="col">Price</th>
            <th scope="col">Quantity</th>
            <th scope="col">Total</th>
            <th scope="col">Remove</th>
          </tr>
        </thead>
        <tbody>

          <?php
              // Loop through each item in the cart
              foreach ($_SESSION['cart'] as $key => $item) {
                
                // Calculate item total
                $item_total = $item['price'] * $item['quantity'];
                $total_price += $item_total;

                // Print the HTML table row for each item
                echo "<tr>";
                echo '<td><img src="assets/images/' . htmlspecialchars($item['image']) . '" class="img-fluid rounded" alt="' . htmlspecialchars($item['name']) . '"></td>';
                echo '<td><h5 class="fs-5">' . htmlspecialchars($item['name']) . '</h5></td>';
                echo '<td>$' . number_format($item['price'], 2) . '</td>';
                echo '<td>' . $item['quantity'] . '</td>';
                echo '<td>$' . number_format($item_total, 2) . '</td>';
                
                // Link to remove item (using the item's key)
                echo '<td><a href="logic/remove_from_cart.php?key=' . $key . '" class="btn btn-danger btn-sm">&times;</a></td>';
                
                echo "</tr>";
              }
          ?>

        </tbody>
      </table>

      <div class="text-end mt-4">
        <h3 class="mb-4">Total: $<?php echo number_format($total_price, 2); ?></h3>
        <a href="product.php" class="btn btn-outline-primary btn-lg me-2">Continue Shopping</a>
        <a href="#" class="btn btn-primary btn-lg">Proceed to Checkout</a>
      </div>

      <?php
        } else {
          // If the cart is empty, show this message
          echo '<div class="text-center p-5">';
          echo '  <h3 class="mb-4">Your cart is currently empty.</h3>';
          echo '  <a href="product.php" class="btn btn-primary btn-lg">Start Shopping</a>';
          echo '</div>';
        }
      ?>
      
    </div> </div> </div> <?php
  // This 'include' pulls in the footer.php file
  include 'includes/footer.php'; 
?>