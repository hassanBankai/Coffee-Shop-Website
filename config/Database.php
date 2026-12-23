<?php
class Database
{
 private const HOST = 'localhost';
 private const USERNAME = 'root';
 private const PASSWORD = '';
 private const DB_NAME = 'coffee_shop';
 private static $connection = null;
 public static function connect()
 {
  if (self::$connection === null) // is the same dataType and value 
  {
   // Throw an exception on any MySQL error (the default differs between PHP versions)
   mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

   self::$connection = mysqli_connect(
    self::HOST,
    self::USERNAME,
    self::PASSWORD,
    self::DB_NAME
   );
   if (!self::$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
   }
   mysqli_set_charset(self::$connection,"utf8mb4");
  }
  return self::$connection;
 }
}
