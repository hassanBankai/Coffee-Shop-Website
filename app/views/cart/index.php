<!-- ==== CART PAGE ==== -->
<main id="cart-page">
  <div class="container">
    <div class="d-flex justify-content-between align-items-baseline">
      <h1>Your Cart</h1>
      <span id="cart-items-count">0 items</span>
    </div>
    <hr>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="row g-5">
      <!-- Items of the cart, filled by cart.js -->
      <div class="col-lg-7">
        <p id="cart-empty">Your cart is empty.</p>
        <ul class="list-unstyled" id="cart-list"></ul>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <a href="index.php?page=reservation" class="btn btn-continue">Continue Shopping</a>
          <span class="cart-total">Total Price: $<span id="cart-total">0</span></span>
        </div>
      </div>

      <!-- Customer details and table, the order is saved by CartController -->
      <div class="col-lg-5">
        <form id="checkout-form" method="post" action="index.php?page=cart" class="needs-validation" novalidate>
          <h2>Your Details</h2>
          <p class="small text-muted">Filled in from your account. Changes are saved to your account.</p>
          <input type="hidden" name="items" id="cart-items-input">

          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" maxlength="255" required
                   value="<?php echo htmlspecialchars($form['name'] ?? ''); ?>">
            <div class="invalid-feedback">Please enter your name.</div>
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="phone" name="phone" maxlength="30" required
                   pattern="\+?[0-9 \-]{7,20}"
                   value="<?php echo htmlspecialchars($form['phone'] ?? ''); ?>">
            <div class="invalid-feedback">Please enter a valid phone number.</div>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" maxlength="255" required
                   value="<?php echo htmlspecialchars($form['email'] ?? ''); ?>">
            <div class="invalid-feedback">Please enter a valid email.</div>
          </div>

          <fieldset class="mb-4">
            <legend class="form-label fs-6">Choose Your Table</legend>
            <div class="table-picker">
              <?php for ($number = 1; $number <= $tablesCount; $number++): ?>
                <input type="radio" class="btn-check" name="table" id="table-<?php echo $number; ?>"
                       value="<?php echo $number; ?>" required
                       <?php echo ($form['table'] ?? 0) === $number ? 'checked' : ''; ?>>
                <label class="btn btn-outline-dark" for="table-<?php echo $number; ?>"><?php echo $number; ?></label>
              <?php endfor; ?>
            </div>
          </fieldset>

          <button type="submit" class="btn btn-checkout w-100">Confirm Reservation</button>
        </form>
      </div>
    </div>
  </div>
</main>
