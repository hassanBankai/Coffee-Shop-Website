<?php
// Check if the current page is Login or Sign Up
// isset() checks whether the page parameter exists in the URL
// in_array() checks if its value is either login or signup
$isAuthPage = isset($_GET['page']) &&
    in_array($_GET['page'], ['login', 'signup']);

// Check if the current page is the Cart page
$isCartPage = isset($_GET['page']) && $_GET['page'] === 'cart';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Define character encoding and responsive viewport -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Website title -->
    <title>Coffee Shop</title>

    <!-- Load Bootstrap CSS -->
    <link href="/Coffee-Shop-Website/public/assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Load Font Awesome icons -->
    <link href="/Coffee-Shop-Website/public/assets/css/all.min.css" rel="stylesheet">

    <!-- Load custom animation styles -->
    <link href="/Coffee-Shop-Website/public/assets/css/animate-custom.css" rel="stylesheet">

    <!-- Load the main website stylesheet -->
    <link href="/Coffee-Shop-Website/public/assets/css/styles.css" rel="stylesheet">

    <?php
    // Load authentication-specific CSS only on Login and Sign Up pages
    if ($isAuthPage):
    ?>
        <link rel="stylesheet" href="/Coffee-Shop-Website/public/assets/css/auth.css">
    <?php endif; ?>

    <!-- Self-hosted fonts (Open Sans, Raleway) on every page -->
    <link rel="stylesheet" href="/Coffee-Shop-Website/public/assets/css/fonts.css">

    <?php
    // Load the cart CSS only on the Cart page
    if ($isCartPage):
    ?>
        <link rel="stylesheet" href="/Coffee-Shop-Website/public/assets/css/cart.css">
    <?php endif; ?>

</head>

<body>

    <?php
    // Check whether the current page is an authentication page
    if ($isAuthPage):
    ?>

        <!-- Header displayed on Login and Sign Up pages -->
        <div class="login-header">

            <!-- Website logo -->
            <img
                src="/Coffee-Shop-Website/public/assets/img/logo.png"
                width="221"
                height="46"
                alt="Coffee Shop home">

            <!-- Navigation containing a link back to the Home section -->
            <nav class="login-navbar">
                <a href="/Coffee-Shop-Website/public/#home-section" class="back-home">
                    ← Back to Home
                </a>
            </nav>

        </div>

    <?php else: ?>

        <?php
        // Load the regular navigation bar on all other pages
        require_once __DIR__ . '/navbar.php';
        ?>

    <?php endif; ?>


    <?php
    // Check if page content has been assigned
    if (isset($content)) {

        // Load the requested page inside the main layout
        require $content;
    }
    ?>


    <?php
    // Load the shared footer on all pages
    require_once __DIR__ . '/footer.php';
    ?>


    <!-- Load Bootstrap JavaScript -->
    <script src="/Coffee-Shop-Website/public/assets/js/bootstrap.bundle.min.js"></script>

    <!-- Load the website's custom JavaScript -->
    <script src="/Coffee-Shop-Website/public/assets/js/custom-scripts.js"></script>

    <?php
    // Load signup-specific JavaScript only on the Sign Up page
    if (isset($_GET['page']) && $_GET['page'] === 'signup'):
    ?>
        <script src="/Coffee-Shop-Website/public/assets/js/signup.js"></script>
    <?php endif; ?>

    <?php
    // Load cart JavaScript only on the Cart page
    if ($isCartPage):
    ?>
        <script src="/Coffee-Shop-Website/public/assets/js/cart.js"></script>
    <?php endif; ?>

</body>

</html>