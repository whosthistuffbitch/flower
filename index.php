<?php
  // This 'include' pulls in the header.php file (which starts the session)
  include '..includes/header.php'; 
  
  // Note: The path is 'includes/header.php' not '../includes/header.php'
  // because index.php is in the root FLOWER folder, not the admin folder.
?>

<div class="container hero-section">
  <div class="row align-items-center">
    
    <div class="col-md-6">
      <h1>with<span class="text-primary">flora</span></h1>
      <p class="fs-5 my-4">Find Your Feeling: Browse Our Curated Bouquets.</p>
      
      <a href="product.php" class="btn btn-primary btn-lg me-2">get started</a>
      <a href="product.php" class="btn btn-outline-primary btn-lg">View collection</a>

      <div class="hero-stats mt-5">
        <div class="stat-item">
          <strong>500+</strong>
          <span>Happy Customers</span>
        </div>
        <div class="stat-item">
          <strong>50+</strong>
          <span>Flower Varieties</span>
        </div>
        <div class="stat-item">
          <strong>24/7</strong>
          <span>Fresh Delivery</span>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="hero-image-container">
        <img src="assets/images/hero-bouquet.jpg" alt="Beautiful Flower Bouquet" class="img-fluid hero-image">
      </div>
    </div>

  </div>
</div>


<div class="container my-5 py-5">
  <div class="row align-items-center">

    <div class="col-lg-6 mb-4">
      <h2>Why Choose FLORA?</h2>
      <p class="fs-5 my-4">For over a decade, we've been crafting moments of joy through the timeless beauty of flowers. Our passion for perfection ensures every bloom tells a story of love, celebration, and natural elegance.</p>

      <div class="row">
        <div class="col-md-6 mb-3">
          <div class="info-card">
            <div class="icon-box">
              <i class="fas fa-truck"></i>
            </div>
            <h5 class="fs-5">Fast Delivery</h5>
            <p>Same-day delivery available for orders placed before 2 PM.</p>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="info-card">
            <div class="icon-box">
              <i class="fas fa-leaf"></i>
            </div>
            <h5 class="fs-5">Fresh Quality</h5>
            <p>Hand-picked flowers sourced directly from premium growers.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <img src="assets/images/flower-shop-interior.jpg" alt="Inside the Flora flower shop" class="img-fluid rounded-4">
    </div>

  </div>
</div>


<div class="container my-5 services-section">
  <div class="row text-center">
    
    <div class="col-md-4 mb-3">
      <div class="info-card">
        <h5 class="fs-4">Wedding Flowers</h5>
        <p>Create unforgettable moments with our bespoke wedding floral designs and arrangements.</p>
      </div>
    </div>
    
    <div class="col-md-4 mb-3">
      <div class="info-card">
        <h5 class="fs-4">Corporate Events</h5>
        <p>Enhance your business events with elegant floral arrangements that leave lasting impressions.</p>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="info-card">
        <h5 class="fs-4">Gift Delivery</h5>
        <p>Surprise your loved ones with thoughtful floral gifts delivered right to their doorstep.</p>
      </div>
    </div>

  </div>
</div>
    
<?php
  // This 'include' pulls in the footer.php file
  // This is the ONLY include at the end.
  include 'includes/footer.php'; 
?>