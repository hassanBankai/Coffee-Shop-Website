<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::PRODUCTMODEL;
require_once dirname(__DIR__, 2) . Dir::ORDERMODEL;
require_once dirname(__DIR__, 2) . Dir::CUSTOMERMODEL;

class CartController
{
    // Number of tables the customer can choose from
    private const TABLES_COUNT = 10;

    // Most pieces of one product in an order
    private const MAX_QUANTITY = 99;

    // Opens the cart page. A POST request is the checkout form.
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkout();
        } elseif (isset($_GET['done']) && isset($_SESSION['order'])) {
            $this->showSuccess();
        } else {
            $this->showCart();
        }
    }

    // Shows the cart and the checkout form, with the errors and the values the customer typed
    private function showCart($errors = [], $form = [])
    {
        $tablesCount = self::TABLES_COUNT;

        $content = dirname(__DIR__, 2) . Dir::CART;
        require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }

    // Shows the final message once, a refresh opens the cart page again
    private function showSuccess()
    {
        $order = $_SESSION['order'];
        unset($_SESSION['order']);

        $content = dirname(__DIR__, 2) . Dir::ORDER_SUCCESS;
        require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }

    // Checks the form, saves the order, then redirects so a refresh cannot send it twice
    private function checkout()
    {
        $form = [
            'name' => trim($_POST['name'] ?? ''),
            'phone' => preg_replace('/[\s-]/', '', $_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'table' => (int) ($_POST['table'] ?? 0),
        ];
        $errors = [];

        try {
            $productModel = new ProductModel();
            $prices = array_column($productModel->getAll(), 'price', 'id');
            $items = $this->readItems($_POST['items'] ?? '', $prices);
            $errors = $this->validate($form, $items);

            if (empty($errors)) {
                $errors = $this->getDuplicateErrors($form);
            }

            if (empty($errors)) {
                $orderModel = new OrderModel();
                $orderId = $orderModel->place($form['name'], $form['phone'], $form['email'], $form['table'], $items);

                $_SESSION['order'] = [
                    'id' => $orderId,
                    'table' => $form['table'],
                    'total' => $this->getTotal($items, $prices),
                ];
                header('Location: index.php?page=cart&done=1');
                exit;
            }
        } catch (Exception $e) {
            $errors[] = 'We could not process your order, please try again.';
        }

        $this->showCart($errors, $form);
    }

    // Turns the cart sent by the browser into [product id => quantity].
    // Returns an empty array if an item is not a real product or has a wrong quantity.
    private function readItems($json, $prices)
    {
        $items = [];

        foreach ((array) json_decode($json, true) as $item) {
            if (!is_array($item)) {
                return [];
            }

            $id = (int) ($item['id'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);

            if (!isset($prices[$id]) || $quantity < 1 || $quantity > self::MAX_QUANTITY) {
                return [];
            }
            $items[$id] = ($items[$id] ?? 0) + $quantity;
        }

        return $items;
    }

    // Returns a list of error messages, empty when the form is valid
    private function validate($form, $items)
    {
        $errors = [];

        if ($form['name'] === '') {
            $errors[] = 'Please enter your name.';
        }
        if (!preg_match('/^\+?[0-9]{7,15}$/', $form['phone'])) {
            $errors[] = 'Please enter a valid phone number.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        }
        if ($form['table'] < 1 || $form['table'] > self::TABLES_COUNT) {
            $errors[] = 'Please choose a table.';
        }
        if (empty($items)) {
            $errors[] = 'Your cart is empty or has items that are no longer available.';
        }

        return $errors;
    }

    // The same person can reserve many tables, but a table can be reserved only once
    private function getDuplicateErrors($form)
    {
        $orderModel = new OrderModel();
        $errors = [];

        if ($orderModel->isTableReserved($form['table'])) {
            $errors[] = 'Table ' . $form['table'] . ' is already reserved, please choose another table.';
        }

        return $errors;
    }

    // Total price of the order, with the prices taken from the database
    private function getTotal($items, $prices)
    {
        $total = 0;

        foreach ($items as $id => $quantity) {
            $total += $prices[$id] * $quantity;
        }

        return $total;
    }
}
