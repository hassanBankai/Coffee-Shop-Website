  <a class="visually-hidden-focusable skip-link" href="#main">Skip to content</a>

  <!-- ==== HEADERWRAP ==== -->
  <header id="home-section">
    <div id="headerwrap">
      <div class="text-center">
        <i class="fa-regular fa-heart icon" aria-hidden="true"></i>
        <h1>Coffee - Makes you Love</h1>
        <p>A Lot Can Happen Over Coffee, Its Awesome!!!</p>
        <a href="#portfolio" class="btn btn-lg btn-coffee">Today's Special</a>
      </div>
    </div>
  </header>
  <div class="div-pattern2" aria-hidden="true"></div>

  <main id="main">
    <!-- ==== SERVICES ==== -->
    <section id="services">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <h2 class="text-center">WHAT WE OFFER</h2>
            <hr>
          </div>
          <div class="col-lg-8 offset-lg-2">
            <p class="large">Here are our Finest products.</p>
          </div>
          <div class="col-lg-4 callout">
            <img src="/Coffee-Shop-Website/public/assets/img/coffee.png" width="82" height="82" alt="" loading="lazy">
            <h3>COFFEE</h3>
            <p>Coffee build your base.</p>
          </div>
          <div class="col-lg-4 callout">
            <img src="/Coffee-Shop-Website/public/assets/img/tea.png" width="80" height="80" alt="" loading="lazy">
            <h3>TEA</h3>
            <p>We have the best Homemade Tea.</p>
          </div>
          <div class="col-lg-4 callout">
            <img src="/Coffee-Shop-Website/public/assets/img/cake.png" width="80" height="80" alt="" loading="lazy">
            <h3>CAKES</h3>
            <p>Come taste our delicious cakes and you won't regret it.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="hero-section">
      <div class="container">
        <div class="highlight d-flex align-items-center justify-content-between flex-wrap gap-4">
          <p>Oh, You like our products and want to reserve a table!<br>
            Click the button on your right to make a reservation.</p>
          <a href="index.php?page=reservation" class="btn btn-reservation">RESERVATION</a>
        </div>
      </div>
    </section>
    <div class="div-pattern" aria-hidden="true"></div>

    <!-- ==== ABOUT ==== -->
    <section id="about">
      <div class="container">
        <div class="row white">
          <div class="col-12">
            <h2 class="text-center">Our Shop</h2>
            <hr>
          </div>
          <div class="col-md-6">
            <img class="img-fluid" src="/Coffee-Shop-Website/public/assets/img/about/about1.jpg" width="600" height="346" alt="A cappuccino with latte art in a white cup" loading="lazy">
          </div>
          <div class="col-md-6">
            <h3>Who we are</h3>
            <p>We are a bunch of people who love coffee just like you do.</p>
            <h3>Why choose us?</h3>
            <p>We have the best products in the market. So, if you value quality you have to give us a visit!</p>
          </div>
        </div>
      </div>
    </section>


<div class="row g-4">



<!-- ==== PORTFOLIO ==== -->
<section id="portfolio" name="portfolio">
    <div class="container">

        <div class="row">
            <h2 class="text-center">What Special</h2>
            <hr>

            <div class="col-lg-8 offset-lg-2 text-center">
                <p class="large">
                    Here are our special items for our special customers!
                </p>
            </div>
        </div>

        <div class="row">

            <?php foreach ($products as $product): ?>
                <?php $modalId = 'item-modal-' . (int) $product['id']; ?>
                <div class="col-md-4">
                    <div class="grid overlay">
                        <figure>
                            <img
                                class="img-fluid"
                                src="/Coffee-Shop-Website/public/assets/img/portfolio/<?php echo htmlspecialchars($product['image_name']); ?>"
                                width="600"
                                height="400"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                loading="lazy"
                            >

                            <figcaption>
                                <h5><?php echo htmlspecialchars($product['name']); ?></h5>

                                <button type="button" class="btn btn-details" data-bs-toggle="modal" data-bs-target="#<?php echo $modalId; ?>">
                                    More Details
                                </button>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- Details of this product, filled by PHP from the database -->
                <div class="modal fade" id="<?php echo $modalId; ?>" tabindex="-1" aria-labelledby="<?php echo $modalId; ?>-label" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="<?php echo $modalId; ?>-label"><?php echo htmlspecialchars($product['name']); ?></h4>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <img class="img-fluid mb-3" src="/Coffee-Shop-Website/public/assets/img/portfolio/<?php echo htmlspecialchars($product['image_name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <p class="mb-0"><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>


    <!-- ==== TEAM MEMBERS ==== -->
    <section id="team">
      <div class="container">
        <div class="row text-center">
          <div class="col-12">
            <h2>Meet Our Chef</h2>
            <hr>
          </div>
          <div class="col-lg-8 offset-lg-2">
            <p class="mb-4">Here are our awesome Chefs that adore making premium products for you!</p>
          </div>

          <div class="col-lg-3">
            <img class="rounded-circle team-photo" src="/Coffee-Shop-Website/public/assets/img/team/team01.jpg" width="120" height="120" alt="Portrait of Rennyl" loading="lazy">
            <h4><strong>Rennyl</strong></h4>
            <p>Our beloved leader.</p>
            <div class="social-links">
              <a href="#" aria-label="Rennyl on X (Twitter)"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
              <a href="#" aria-label="Rennyl on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a href="#" aria-label="Rennyl on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            </div>
          </div>

          <div class="col-lg-3">
            <img class="rounded-circle team-photo" src="/Coffee-Shop-Website/public/assets/img/team/team02.jpg" width="120" height="120" alt="Portrait of Kristean" loading="lazy">
            <h4><strong>Kristean</strong></h4>
            <p>The Green Tea Specialist.</p>
            <div class="social-links">
              <a href="#" aria-label="Kristean on X (Twitter)"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
              <a href="#" aria-label="Kristean on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a href="#" aria-label="Kristean on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            </div>
          </div>

          <div class="col-lg-3">
            <img class="rounded-circle team-photo" src="/Coffee-Shop-Website/public/assets/img/team/team03.jpg" width="120" height="120" alt="Portrait of Angilica" loading="lazy">
            <h4><strong>Angilica</strong></h4>
            <p>She loves making awesome Cappuccino.</p>
            <div class="social-links">
              <a href="#" aria-label="Angilica on X (Twitter)"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
              <a href="#" aria-label="Angilica on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a href="#" aria-label="Angilica on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            </div>
          </div>

          <div class="col-lg-3">
            <img class="rounded-circle team-photo" src="/Coffee-Shop-Website/public/assets/img/team/team04.jpg" width="120" height="120" alt="Portrait of Shannon" loading="lazy">
            <h4><strong>Shannon</strong></h4>
            <p>The best Chocolate Cake chef in the world.</p>
            <div class="social-links">
              <a href="#" aria-label="Shannon on X (Twitter)"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
              <a href="#" aria-label="Shannon on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a href="#" aria-label="Shannon on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==== CONTACT ==== -->
    <section id="contact">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <h2 class="text-center">Get In Touch</h2>
            <hr>
          </div>
        </div>
        <div class="row">
          <div class="col-md-7">
            <strong>Please give us your feedback!</strong>

                 <?php 
                    
                    if($feedbackSubmitted===true){
                   ?>
                
               <div class="alert alert-coffee alert-dismissible fade show " role="alert">
                 We have received your feedback, Thanks!
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>

               </div>

               <?php } ?>

                   <!-- Error Alert -->
                 <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger" role="alert">

                     <?php foreach ($errors as $error): ?>

                        <p><?= htmlspecialchars($error) ?></p>

                     <?php endforeach; ?>

                    </div>

                  <?php endif; ?>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars(implode(' ', $errors)); ?></div>
            <?php endif; ?>
            <form id="contact-form" class="form" method="post" action="" novalidate>
              <div class="row g-3">
                <div class="col-12">
                  <label for="name" class="visually-hidden">Name</label>
                  <input class="form-control" id="name" name="name" placeholder="Name" type="text" autocomplete="name" required>
                  <div class="invalid-feedback">Please tell us your name.</div>
                </div>
                <div class="col-12">
                  <label for="email" class="visually-hidden">Email</label>
                  <input class="form-control" id="email" name="email" placeholder="Email" type="email" autocomplete="email" required>
                  <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>
                <div class="col-12">
                  <label for="message" class="visually-hidden">Message</label>
                  <textarea class="form-control" id="message" name="message" placeholder="Message" rows="5" required></textarea>
                </div>
                <div class="col-12 text-start">
                  <button class="btn btn-lg btn-coffee" type="submit">Send Message</button>
                </div>
              </div>
            </form>
          </div>

          <div class="col-md-5">
            <div class="contact-item">
              <i class="fa-solid fa-location-dot fa-2x" aria-hidden="true"></i> 
              <strong>Coffee Shop</strong>
              <address>321 Awesome Street<br>New York, NY 12345</address>
            </div>
            <div class="contact-item">
              <i class="fa-regular fa-envelope fa-2x" aria-hidden="true"></i>
              <p><a class="text-reset text-decoration-none" href="mailto:info@coffee-shop.com">info@coffee-shop.com</a></p>
            </div>
            <div class="contact-item">
              <i class="fa-solid fa-phone fa-2x" aria-hidden="true"></i>
              <p><a class="text-reset text-decoration-none" href="tel:+12351231234">+1 235 123 1234</a></p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  

