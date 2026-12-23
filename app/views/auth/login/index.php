
<link rel="stylesheet" href="/Coffee-Shop-Website/public/assets/css/auth.css">

<main class="login-page">

  <section class="login-card" aria-labelledby="login-title">

    <a class="login-brand" href="/Coffee-Shop-Website/public/" aria-label="Coffee Shop home">

      <span class="login-brand-icon" aria-hidden="true">☕</span>

      <span>Coffee Shop</span>
    </a>

    <h1 id="login-title">Welcome Back!</h1>

    <p class="login-subtitle">
      Sign in to manage your table reservations and coffee orders.
    </p>

    <?php if (!empty($error)): ?>
      <div class="login-alert login-alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form class="login-form" action="?page=login" method="post">

      <div class="login-field">

        <label for="login-email">Email Address</label>

        <div class="login-input-wrap">

          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3.5" y="5.5" width="17" height="13" rx="1.5"></rect>
            <path d="m4.5 7 7.5 6 7.5-6"></path>
          </svg>

          <input
            id="login-email"
            type="email"
            name="email"
            placeholder="guest@coffeeshop.com"
            autocomplete="email"
            value="<?= htmlspecialchars($oldEmail ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required>

        </div>
      </div>

      <div class="login-field">

        <label for="login-password">Password</label>

        <div class="login-input-wrap">

          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="5" y="10" width="14" height="11" rx="1.5"></rect>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
            <path d="M12 14v3"></path>
          </svg>

          <input
            id="login-password"
            type="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required>

          <button
            class="password-toggle"
            type="button"
            aria-label="Show password"
            aria-pressed="false">

            <svg class="eye-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
              <circle cx="12" cy="12" r="2.7"></circle>
            </svg>

          </button>
        </div>
      </div>

      <div class="login-options">

        <a href="#" class="login-text-link">Forgot Password?</a>

      </div>

      <button class="login-submit" type="submit">SIGN IN</button>

    </form>

    <p class="login-signup">

      Don't have an account?

      <a href="?page=signup">Sign Up</a>

    </p>

  </section>
</main>

<script src="/Coffee-Shop-Website/public/assets/js/login.js"></script>