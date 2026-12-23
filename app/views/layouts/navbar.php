<!-- ==== NAVBAR (shared by all pages that use the main layout) ==== -->
<div id="navbar-main">
  <nav class="navbar navbar-expand-lg fixed-top" aria-label="Main navigation">
    <div class="container">
      <img
        src="/Coffee-Shop-Website/public/assets/img/logo.png"
        width="221"
        height="46"
        alt="Coffee Shop home">

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
        aria-controls="navbarNav"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <!-- Links to the sections of the home page -->
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#home-section">Welcome</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#services">We Offer</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#about">Our Shop</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#portfolio">Special</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#team">Chef Team</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#contact">Get In Touch</a>
          </li>
        </ul>

        <!-- Login link, or a greeting and logout link when a customer is logged in -->
        <nav class="login-navbar">
          <?php if (isset($_SESSION['customer'])): ?>
            <span class="nav-greeting">Hi, <?= htmlspecialchars(explode(' ', $_SESSION['customer']['name'])[0]) ?></span>
            <a href="?page=logout" class="back-home">Logout</a>
          <?php else: ?>
            <a href="?page=login" class="back-home">login</a>
          <?php endif; ?>
        </nav>
      </div>
    </div>
  </nav>
</div>
