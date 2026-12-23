<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::PRODUCTMODEL;
require_once dirname(__DIR__, 2) . Dir::FEEDBACKMODEL;

class HomeController
{
    public function index()
    {
        $errors = [];
        $feedbackSubmitted = false;

        // The contact form on the home page posts here
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if ($name === '') {
                $errors[] = 'Name is required.';
            }
            if ($email === '') {
                $errors[] = 'Email is required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            }
            if ($message === '') {
                $errors[] = 'Message is required.';
            }

            if (empty($errors)) {
                if ((new FeedbackModel())->save($name, $email, $message)) {
                    $feedbackSubmitted = true;
                } else {
                    $errors[] = 'Something went wrong. Please try again.';
                }
            }
        }

        // Add the portfolio products if they are not in the database yet
        $productModel = new ProductModel();
        $productModel->seedPortfolioProducts();
        $products = $productModel->getAll();

        $content = dirname(__DIR__, 2) . Dir::HOME;
        require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }
}
