
<main class="login-page signup-page">

  <div class="login-card signup-card">

    <div class="login-card-header">

      <h2>Create Account</h2>

      <p>Join our coffee community today!</p>

    </div>

    <?php if (!empty($error)): ?>
      <div class="login-alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form id="signup-form" action="?page=signup" method="POST">

      <div class="form-group">

        <label for="signup-name">Full Name</label>

        <input
          type="text"
          id="signup-name"
          name="name"
          placeholder="Enter your full name"
          value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
          required>
      </div>

      <div class="form-group">

        <label for="signup-email">Email Address</label>

        <input
          type="email"
          id="signup-email"
          name="email"
          placeholder="Enter your email"
          value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
          required>
      </div>

      <!-- Phone number (the customer table requires it) -->
      <div class="form-group">
        <label for="signup-phone">Phone Number</label>
        <input
          type="tel"
          id="signup-phone"
          name="phone"
          placeholder="Enter your phone number"
          pattern="\+?[0-9 ]{7,15}"
          value="<?= htmlspecialchars($old['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
          required>
      </div>

      <div class="form-group">

        <label for="signup-password">Password</label>

        <input
          type="password"
          id="signup-password"
          name="password"
          placeholder="Create a password (min 8 characters)"
          minlength="8"
          required>
      </div>

      <div class="form-group">

        <label for="confirm-password">Confirm Password</label>

        <input
          type="password"
          id="confirm-password"
          name="confirm_password"
          placeholder="Confirm your password"
          required>
      </div>

      <div class="signup-terms">

        <label>

          <input type="checkbox" id="terms-checkbox" name="terms" value="1" required>

          I agree to the Terms & Conditions

        </label>
      </div>

      <button type="submit" class="login-submit">
        Create Account
      </button>

    </form>

    <div class="signup-footer">

      <p>

        Already have an account?

        <a href="?page=login">Sign In</a>
      </p>

    </div>

  </div>

</main>