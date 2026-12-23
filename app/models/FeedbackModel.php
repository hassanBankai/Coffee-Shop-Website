<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;

class FeedbackModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Saves a feedback message. Returns true on success
    public function save($name, $email, $message)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO feedback (name, email, message) VALUES (?, ?, ?)");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    }
}
