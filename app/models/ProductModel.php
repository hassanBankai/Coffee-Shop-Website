<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;

class ProductModel
{
 private $db;

 public function __construct()
 {
  $this->db = Database::connect();
 }

 public function getAll()
 {
  $query = "SELECT * FROM product";

  $result = mysqli_query($this->db, $query);

  if (!$result) {
   die("Query Failed: " . mysqli_error($this->db));
  }

  return mysqli_fetch_all($result, MYSQLI_ASSOC);
 }
}
