<?php
// Paths of the project files, relative to the project root
class Dir
{
    public const HOME = '/app/views/home/index.php';
    public const HOME_CONTROLLER = '/app/controllers/HomeController.php';
    public const MAIN_LAYOUT = '/app/views/layouts/main.php';
    public const DATABASE = '/config/Database.php';
    public const PRODUCTMODEL = '/app/models/ProductModel.php';
    public const CUSTOMER_MODEL = '/app/models/CustomerModel.php';
    public const ORDERMODEL = '/app/models/OrderModel.php';
    public const FEEDBACKMODEL = '/app/models/FeedbackModel.php';

    public const LOGIN = '/app/views/auth/login/index.php';
    public const SIGNUP = '/app/views/auth/signup/index.php';
    public const AUTH_CONTROLLER = '/app/controllers/AuthController.php';

    public const RESERVATION = '/app/views/reservation/index.php';
    public const RESERVATION_CONTROLLER = '/app/controllers/ReservationController.php';

    public const CART = '/app/views/cart/index.php';
    public const ORDER_SUCCESS = '/app/views/cart/success.php';
    public const CART_CONTROLLER = '/app/controllers/CartController.php';
}
