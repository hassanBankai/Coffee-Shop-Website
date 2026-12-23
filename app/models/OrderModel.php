<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;
require_once dirname(__DIR__, 2) . Dir::CUSTOMER_MODEL;

class OrderModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Saves an order, its items, and the reservation on the customer. Returns the new order id.
    // $items: [product id => quantity]
    public function place($customerId, $table, $items)
    {
        // Everything is saved or nothing is
        mysqli_begin_transaction($this->db);

        try {
            $orderId = $this->addOrder($customerId, $table);
            $this->addItems($orderId, $items);
            (new CustomerModel())->setReservation($customerId, $table, $orderId);

            mysqli_commit($this->db);
        } catch (Throwable $e) {
            mysqli_rollback($this->db);
            throw $e;
        }

        return $orderId;
    }

    // True if an order already has this table
    public function isTableReserved($table)
    {
        $stmt = mysqli_prepare($this->db, "SELECT 1 FROM orders WHERE table_reserved = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $table);
        mysqli_stmt_execute($stmt);
        $found = mysqli_stmt_get_result($stmt)->num_rows > 0;
        mysqli_stmt_close($stmt);

        return $found;
    }

    // Adds a row to the orders table and returns its id
    private function addOrder($customerId, $table)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO orders (customer_id, table_reserved, order_date) VALUES (?, ?, CURDATE())");
        mysqli_stmt_bind_param($stmt, "ii", $customerId, $table);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return mysqli_insert_id($this->db);
    }

    // Adds one order_item row per product
    private function addItems($orderId, $items)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO order_item (order_id, product_id, quantity) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iii", $orderId, $productId, $quantity);

        foreach ($items as $productId => $quantity) {
            mysqli_stmt_execute($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}
