<?php
require_once dirname(__DIR__) . '/core/constants/Dir.php';

// Sessions remember the logged-in customer
session_start();

// The page is chosen with the URL, e.g. index.php?page=reservation. The default is home.
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'login':
        // POST checks the login, any other request shows the form
        require_once dirname(__DIR__) . Dir::AUTH_CONTROLLER;
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;

    case 'signup':
        // POST creates the account, any other request shows the form
        require_once dirname(__DIR__) . Dir::AUTH_CONTROLLER;
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->signup();
        } else {
            $controller->showSignup();
        }
        break;

    case 'logout':
        require_once dirname(__DIR__) . Dir::AUTH_CONTROLLER;
        (new AuthController())->logout();
        break;

    case 'reservation':
        require_once dirname(__DIR__) . Dir::RESERVATION_CONTROLLER;
        (new ReservationController())->index();
        break;

    case 'cart':
        // POST saves the order, any other request shows the cart
        require_once dirname(__DIR__) . Dir::CART_CONTROLLER;
        (new CartController())->index();
        break;

    default:
        // Unknown pages show the home page
        require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;
        (new HomeController())->index();
        break;
}
