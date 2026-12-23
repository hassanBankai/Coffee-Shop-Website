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

    // All products, in the order they were added
    public function getAll()
    {
        $result = mysqli_query($this->db, "SELECT * FROM product ORDER BY id");

        if (!$result) {
            die("Query Failed: " . mysqli_error($this->db));
        }

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Adds a product. If its image is already in the table, the existing row is left unchanged,
    // so prices and descriptions edited in the database are never overwritten.
    public function addProduct($name, $price, $description, $imageName)
    {
        $query = "INSERT INTO product (name, price, description, image_name)
                  VALUES (?, ?, ?, ?)
                  ON DUPLICATE KEY UPDATE image_name = image_name";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "siss", $name, $price, $description, $imageName);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Adds the portfolio products (the images in public/assets/img/portfolio).
    // Safe to call on every page load: products that already exist are not added again.
    public function seedPortfolioProducts()
    {
        $products = [
            ['name' => 'Chocolate Cake', 'price' => 100, 'description' => "A cake flavored with chocolate and vanilla. We are sure it will be your favorite!", 'image_name' => 'folio01.jpg'],
            ['name' => 'Rose Cake', 'price' => 120, 'description' => "Going on a date? Take this and you will thank us later!", 'image_name' => 'folio02.jpg'],
            ['name' => 'Cookies', 'price' => 150, 'description' => "Who doesn't love some delicious cookies with warm milk!", 'image_name' => 'folio03.jpg'],
            ['name' => 'Green Tea', 'price' => 30, 'description' => "Ready for the best green tea you will ever have!", 'image_name' => 'folio04.jpg'],
            ['name' => 'Nescafé', 'price' => 40, 'description' => "Make Your Day Tastier with one cup of Nescafé!", 'image_name' => 'folio05.jpg'],
            ['name' => 'Cappuccino', 'price' => 50, 'description' => "A light, foamy cappuccino is a beloved drink for many coffee enthusiasts!", 'image_name' => 'folio06.jpg'],
        ];

        foreach ($products as $p) {
            $this->addProduct($p['name'], $p['price'], $p['description'], $p['image_name']);
        }
    }
}
