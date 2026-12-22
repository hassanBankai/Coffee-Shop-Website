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

    // Returns the customer with this email (including the password hash), or null
    public function findByEmail($email)
    {
        $query = "SELECT id, name, email, password FROM customer WHERE email = ? LIMIT 1";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        return $customer ? $customer : null;
    }

    // Saves a new customer and returns the id.
    // $passwordHash comes from password_hash(), never the plain password
    public function create($name, $phone, $email, $passwordHash)
    {
        $query = "INSERT INTO customer (name, phone_number, email, password) VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $passwordHash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return mysqli_insert_id($this->db);
    }

    // Returns the id of the customer with this email, or saves a new one.
    // A guest has an empty password, so nobody can log in with it
    public function findOrCreate($name, $phone, $email)
    {
        $customer = $this->findByEmail($email);

        if ($customer) {
            return $customer['id'];
        }

        return $this->create($name, $phone, $email, '');
    }

    // Saves the last table and order of the customer
    public function setReservation($customerId, $table, $orderId)
    {
        $query = "UPDATE customer SET table_reserved = ?, order_id = ? WHERE id = ?";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "iii", $table, $orderId, $customerId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
