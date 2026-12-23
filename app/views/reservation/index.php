<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Pick your favourite items and reserve a table at our coffee shop.">
  <meta name="theme-color" content="#e89a2f">
  <title>Reservation | Coffee Shop</title>

  <link href="assets/img/favicon.png" rel="icon">

  <!-- Same stylesheets as the home page, plus the styles for this page -->
  <link href="assets/css/fonts.css" rel="stylesheet">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/all.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
  <link href="assets/css/reservation.css" rel="stylesheet">
  <link href="assets/css/cart.css" rel="stylesheet">
</head>
<body>
  <a class="visually-hidden-focusable skip-link" href="#main">Skip to content</a>

  <!-- ==== NAVBAR ==== -->
  <div id="navbar-main" class="fixed-top">
    <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
      <div class="container">
        <a class="navbar-brand logo" href="index.php">
          <img src="assets/img/logo.png" width="221" height="46" alt="Coffee Shop home">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item ms-lg-3">
              <!-- Opens and closes the cart panel, the count is updated by cart.js -->
              <button type="button" class="btn btn-cart" id="cart-button" data-bs-toggle="collapse" data-bs-target="#cart" aria-expanded="false" aria-controls="cart">
                Cart <span class="badge" id="cart-count">0</span>
              </button>
            </li>
            <li class="nav-item">
              <?php if (isset($_SESSION['customer'])): ?>
                <a class="nav-link" href="index.php?page=logout">Logout</a>
              <?php else: ?>
                <a class="nav-link" href="index.php?page=login">Login</a>
              <?php endif; ?>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- ==== CART ==== -->
    <div class="collapse" id="cart">
      <div class="container" id="cart-panel">
        <div class="d-flex justify-content-between align-items-baseline">
          <h2>Your Cart</h2>
          <span id="cart-items-count">0 items</span>
        </div>

        <p id="cart-empty">Your cart is empty. Press Add to Cart on the items you like.</p>
        <ul class="list-unstyled" id="cart-list"></ul>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-continue" data-bs-toggle="collapse" data-bs-target="#cart">Continue Shopping</button>
            <a href="index.php?page=cart" class="btn btn-checkout">Go to Cart</a>
          </div>
          <span class="cart-total">Total Price: $<span id="cart-total">0</span></span>
        </div>
      </div>
    </div>
  </div>

  <!-- ==== PAGE HEADER ==== -->
  <header id="reservation-header">
    <div class="container text-center">
      <h1>Reserve Your Table</h1>
      <p>Choose what you would like to enjoy, and we will keep a table ready for you.</p>
    </div>
  </header>
  <div class="reservation-divider" aria-hidden="true"></div>

  <main id="main">
    <!-- ==== INTRO ==== -->
    <section id="reservation-intro">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 offset-lg-2 text-center">
            <h2>How it works</h2>
            <hr>
            <p class="large">Booking with us only takes a minute.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ==== STEPS ==== -->
    <section id="reservation-steps">
      <div class="container">
        <div class="row g-4 text-center">
          <div class="col-md-4">
            <span class="step-number">1</span>
            <h3>Pick your items</h3>
            <p>Look through our special items and choose what you like.</p>
          </div>
          <div class="col-md-4">
            <span class="step-number">2</span>
            <h3>Reserve</h3>
            <p>Send your order and we will prepare it for you.</p>
          </div>
          <div class="col-md-4">
            <span class="step-number">3</span>
            <h3>Come and enjoy</h3>
            <p>Visit us, your table will be waiting.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ==== ITEMS TABLE ==== -->
    <section id="reservation-items">
      <div class="container">
        <h2 class="text-center">Our Special Items</h2>
        <hr>

        <div class="table-responsive">
          <table class="table align-middle reservation-table">
            <thead>
              <tr>
                <th scope="col">Image</th>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Description</th>
                <th scope="col">Cart</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($products)): ?>
                <tr>
                  <td colspan="5" class="text-center">No items available right now.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($products as $product): ?>
                  <tr data-id="<?php echo (int) $product['id']; ?>"
                      data-name="<?php echo htmlspecialchars($product['name']); ?>"
                      data-price="<?php echo (int) $product['price']; ?>">
                    <td>
                      <img src="/Coffee-Shop-Website/public/assets/img/portfolio/<?php echo htmlspecialchars($product['image_name']); ?>"
                           width="100" height="67"
                           alt="<?php echo htmlspecialchars($product['name']); ?>"
                           loading="lazy">
                    </td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td>$<?php echo htmlspecialchars($product['price']); ?></td>
                    <td><?php echo htmlspecialchars($product['description']); ?></td>
                    <td>
                      <button type="button" class="btn btn-add add-to-cart">Add to Cart</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Makes the button always visible -->
        <div class="text-center">
          <a href="index.php?page=cart" class="btn btn-reserve" id="reserve-button">Reserve</a>
        </div>
      </div>
    </section>


  </main>

  <?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/custom-scripts.js"></script>
  <script src="assets/js/cart.js"></script>
</body>
</html>
