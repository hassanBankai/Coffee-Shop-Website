<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Welcome to our Coffee Shop</title>

    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
    <link href="assets/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/css/animate-custom.css" rel="stylesheet">
</head>

<body data-target="#navbar-main">

    <?php require_once __DIR__ . '/navbar.php'; ?>

    <?php 
    
        if (isset($content)) {
            require_once $content;
        } else {
            echo "Content file is not defined.";
        }
    ?>

    <?php require_once __DIR__ . '/footer.php'; ?>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.easing.1.3.js"></script>
    <script src="assets/js/smoothscroll.js"></script>
    <script src="assets/js/custom-scripts.js"></script>

</body>
</html>