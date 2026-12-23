<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;

class CustomerModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // The customer with this email, including the password hash, or null
    public function findByEmail($email)
    {
        $stmt = mysqli_prepare($this->db, "SELECT id, name, email, password FROM customer WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        return $customer ? $customer : null;
    }

    // The customer with this id (without the password), or null
    public function findById($id)
    {
        $stmt = mysqli_prepare($this->db, "SELECT id, name, phone_number, email FROM customer WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        return $customer ? $customer : null;
    }

    // Saves a new customer and returns its id.
    // $passwordHash must come from password_hash(), never a plain password
    public function create($name, $phone, $email, $passwordHash)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO customer (name, phone_number, email, password) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $passwordHash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return mysqli_insert_id($this->db);
    }

    // Saves the name, phone number and email that the customer edited on the checkout form
    public function updateDetails($id, $name, $phone, $email)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE customer SET name = ?, phone_number = ?, email = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $name, $phone, $email, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Saves the table and the order of the customer's latest reservation
    public function setReservation($customerId, $table, $orderId)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE customer SET table_reserved = ?, order_id = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "iii", $table, $orderId, $customerId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
