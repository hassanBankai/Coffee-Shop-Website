<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::PRODUCTMODEL;
require_once dirname(__DIR__, 2) . Dir::ORDERMODEL;
require_once dirname(__DIR__, 2) . Dir::CUSTOMER_MODEL;

class CartController
{
    // Number of tables a customer can choose from
    private const TABLES_COUNT = 10;

    // Most pieces of one product in an order
    private const MAX_QUANTITY = 99;

    public function index()
    {
        // Only logged-in customers can reserve a table
        if (!isset($_SESSION['customer'])) {
            header('Location: ?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkout();
        } elseif (isset($_GET['done']) && isset($_SESSION['order'])) {
            $this->showSuccess();
        } else {
            $this->showCart();
        }
    }

    // Shows the cart and the checkout form.
    // $posted holds the values the customer sent (after an error); otherwise they come from the account.
    private function showCart($errors = [], $table = 0, $posted = null)
    {
        if ($posted === null) {
            $customer = (new CustomerModel())->findById($_SESSION['customer']['id']);
            $posted = [
                'name' => $customer['name'],
                'phone' => $customer['phone_number'],
                'email' => $customer['email'],
            ];
        }

        $form = $posted + ['table' => $table];
        $tablesCount = self::TABLES_COUNT;

        $content = dirname(__DIR__, 2) . Dir::CART;
        require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }

    // Shows the confirmation once. A refresh of the page shows the cart again.
    private function showSuccess()
    {
        $order = $_SESSION['order'];
        unset($_SESSION['order']);

        $content = dirname(__DIR__, 2) . Dir::ORDER_SUCCESS;
        require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }

    // Saves the customer's details and the order, then redirects so a refresh cannot send it twice
    private function checkout()
    {
        $customerId = $_SESSION['customer']['id'];
        $form = [
            'name' => trim($_POST['name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
        ];
        $table = (int) ($_POST['table'] ?? 0);

        try {
            $customerModel = new CustomerModel();
            $orderModel = new OrderModel();

            $prices = array_column((new ProductModel())->getAll(), 'price', 'id');
            $items = $this->readItems($_POST['items'] ?? '', $prices);

            $errors = $this->validate($form, $table, $items);

            // The email must not belong to another account
            if (empty($errors)) {
                $owner = $customerModel->findByEmail($form['email']);
                if ($owner && (int) $owner['id'] !== (int) $customerId) {
                    $errors[] = 'This email is already used by another account.';
                }
            }

            if (empty($errors) && $orderModel->isTableReserved($table)) {
                $errors[] = 'Table ' . $table . ' is already reserved, please choose another table.';
            }

            if (empty($errors)) {
                $customerModel->updateDetails($customerId, $form['name'], $form['phone'], $form['email']);
                $_SESSION['customer']['name'] = $form['name'];
                $_SESSION['customer']['email'] = $form['email'];

                $orderId = $orderModel->place($customerId, $table, $items);

                $_SESSION['order'] = [
                    'id' => $orderId,
                    'table' => $table,
                    'total' => $this->getTotal($items, $prices),
                ];
                header('Location: index.php?page=cart&done=1');
                exit;
            }
        } catch (Exception $e) {
            // The real error goes to the server log; the customer sees a short message
            error_log($e->getMessage());
            $errors = ['We could not process your order, please try again.'];
        }

        $this->showCart($errors, $table, $form);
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

    // Returns the error messages for the form and the cart. Empty when valid.
    private function validate($form, $table, $items)
    {
        $errors = [];

        if ($form['name'] === '' || mb_strlen($form['name']) > 255) {
            $errors[] = 'Please enter your name.';
        }
        if (!preg_match('/^\+?[0-9 \-]{7,20}$/', $form['phone'])) {
            $errors[] = 'Please enter a valid phone number.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 255) {
            $errors[] = 'Please enter a valid email.';
        }
        if ($table < 1 || $table > self::TABLES_COUNT) {
            $errors[] = 'Please choose a table.';
        }
        if (empty($items)) {
            $errors[] = 'Your cart is empty or has items that are no longer available.';
        }

        return $errors;
    }

    // Total price, with the prices taken from the database
    private function getTotal($items, $prices)
    {
        $total = 0;

        foreach ($items as $id => $quantity) {
            $total += $prices[$id] * $quantity;
        }

        return $total;
    }
}
