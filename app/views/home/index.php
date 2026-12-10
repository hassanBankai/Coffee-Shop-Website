<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Our coffee shop serves fresh coffee, homemade tea and delicious cakes. Come say hello and reserve a table.">
  <meta name="author" content="khaled">
  <meta name="theme-color" content="#e89a2f">
  <title>Welcome to our Coffee Shop</title>

  <link href="assets/img/favicon.png" rel="icon">

  <!-- Self-hosted fonts (Open Sans, Raleway) -->
  <link href="assets/css/fonts.css" rel="stylesheet">

  <!-- Bootstrap 5.3 core CSS -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons and custom CSS -->
  <link href="assets/css/icons.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar-main" data-bs-root-margin="0px 0px -40%">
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
            <img src="assets/img/coffee.png" width="82" height="82" alt="" loading="lazy">
            <h3>COFFEE</h3>
            <p>Coffee build your base.</p>
          </div>
          <div class="col-lg-4 callout">
            <img src="assets/img/tea.png" width="80" height="80" alt="" loading="lazy">
            <h3>TEA</h3>
            <p>We have the best Homemade Tea.</p>
          </div>
          <div class="col-lg-4 callout">
            <img src="assets/img/cake.png" width="80" height="80" alt="" loading="lazy">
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
          <a href="#" class="btn btn-reservation">RESERVATION</a>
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
            <img class="img-fluid" src="assets/img/about/about1.jpg" width="600" height="346" alt="A cappuccino with latte art in a white cup" loading="lazy">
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

    <!-- ==== PORTFOLIO ==== -->
    <section id="portfolio">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <h2 class="text-center">What Special</h2>
            <hr>
          </div>
          <div class="col-lg-8 offset-lg-2 text-center">
            <p class="large">Here are our special items for our special customers!</p>
          </div>
        </div>

        <div class="row g-4">
          <!-- PORTFOLIO ITEM 1 -->
          <div class="col-md-4">
            <div class="grid overlay">
              <figure>
                <img class="img-fluid" src="assets/img/portfolio/folio01.jpg" width="600" height="400" alt="Chocolate cake" loading="lazy">
                <figcaption>
                  <h5>Chocolate Cake</h5>
                  <button type="button" class="btn btn-details" data-bs-toggle="modal" data-bs-target="#itemModal" data-description="A cake flavored with chocolate and vanilla. We are sure it will be your favorite!">More Details</button>
                </figcaption>
              </figure>
            </div>
          </div>

          <!-- PORTFOLIO ITEM 2 -->
          <div class="col-md-4">
            <div class="grid overlay">
              <figure>
                <img class="img-fluid" src="assets/img/portfolio/folio02.jpg" width="600" height="400" alt="Rose cake" loading="lazy">
                <figcaption>
                  <h5>Rose Cake</h5>
                  <button type="button" class="btn btn-details" data-bs-toggle="modal" data-bs-target="#itemModal" data-description="Going on a date? Take this and you will thank us later!">More Details</button>
                </figcaption>
              </figure>
            </div>
          </div>

          <!-- PORTFOLIO ITEM 3 -->
          <div class="col-md-4">
            <div class="grid overlay">
              <figure>
                <img class="img-fluid" src="assets/img/portfolio/folio03.jpg" width="600" height="400" alt="Cookies" loading="lazy">
                <figcaption>
                  <h5>Cookies</h5>
                  <button type="button" class="btn btn-details" data-bs-toggle="modal" data-bs-target="#itemModal" data-description="Who doesn't love some delicious cookies with warm milk!">More Details</button>
                </figcaption>
              </figure>
            </div>
          </div>

          <!-- PORTFOLIO ITEM 4 -->
          <div class="col-md-4">
            <div class="grid overlay">
              <figure>
                <img class="img-fluid" src="assets/img/portfolio/folio04.jpg" width="474" height="304" alt="Green tea" loading="lazy">
                <figcaption>
                  <h5>Green Tea</h5>
                  <button type="button" class="btn btn-details" data-bs-toggle="modal" data-bs-target="#itemModal" data-description="Ready for the best green tea you will ever have!">More Details</button>
                </figcaption>
              </figure>
            </div>
          </div>

          <!-- PORTFOLIO ITEM 5 -->
          <div class="col-md-4">
            <div class="grid overlay">
              <figure>
                <img class="img-fluid" src="assets/img/portfolio/folio05.jpg" width="600" height="400" alt="Nescafé" loading="lazy">
                <figcaption>
                  <h5>Nescafé</h5>
                  <button type="button" class="btn btn-details" data-bs-toggle="modal" data-bs-target="#itemModal" data-description="Make Your Day Tastier with one cup of Nescafé!">More Details</button>
                </figcaption>
              </figure>
            </div>
          </div>

          <!-- PORTFOLIO ITEM 6 -->
          <div class="col-md-4">
            <div class="grid overlay">
              <figure>
                <img class="img-fluid" src="assets/img/portfolio/folio06.jpg" width="600" height="400" alt="Cappuccino" loading="lazy">
                <figcaption>
                  <h5>Cappuccino</h5>
                  <button type="button" class="btn btn-details" data-bs-toggle="modal" data-bs-target="#itemModal" data-description="A light, foamy cappuccino is a beloved drink for many coffee enthusiasts!">More Details</button>
                </figcaption>
              </figure>
            </div>
          </div>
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
            <img class="rounded-circle team-photo" src="assets/img/team/team01.jpg" width="120" height="120" alt="Portrait of Rennyl" loading="lazy">
            <h4><strong>Rennyl</strong></h4>
            <p>Our beloved leader.</p>
            <div class="social-links">
              <a href="#" aria-label="Rennyl on X (Twitter)"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
              <a href="#" aria-label="Rennyl on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a href="#" aria-label="Rennyl on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            </div>
          </div>

          <div class="col-lg-3">
            <img class="rounded-circle team-photo" src="assets/img/team/team02.jpg" width="120" height="120" alt="Portrait of Kristean" loading="lazy">
            <h4><strong>Kristean</strong></h4>
            <p>The Green Tea Specialist.</p>
            <div class="social-links">
              <a href="#" aria-label="Kristean on X (Twitter)"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
              <a href="#" aria-label="Kristean on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a href="#" aria-label="Kristean on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            </div>
          </div>

          <div class="col-lg-3">
            <img class="rounded-circle team-photo" src="assets/img/team/team03.jpg" width="120" height="120" alt="Portrait of Angilica" loading="lazy">
            <h4><strong>Angilica</strong></h4>
            <p>She loves making awesome Cappuccino.</p>
            <div class="social-links">
              <a href="#" aria-label="Angilica on X (Twitter)"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
              <a href="#" aria-label="Angilica on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a href="#" aria-label="Angilica on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            </div>
          </div>

          <div class="col-lg-3">
            <img class="rounded-circle team-photo" src="assets/img/team/team04.jpg" width="120" height="120" alt="Portrait of Shannon" loading="lazy">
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
            <form id="contact-form" class="form needs-validation" method="post" action="" novalidate>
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
                  <textarea class="form-control" id="message" name="message" placeholder="Message" rows="5"></textarea>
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

  

  <!-- ==== ITEM DETAILS MODAL (one shared modal, filled from the clicked card by custom-scripts.js) ==== -->
  <div class="modal fade" id="itemModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="itemModalLabel"></h4>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img class="img-fluid mb-3" src="" alt="">
          <p class="mb-0"></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5.3 bundle (includes Popper) and site scripts -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
