<?php

require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/src/config/database.php";

use App\Models\Product;
use App\Repositories\ProductRepository;

$repository = new ProductRepository($pdo);

$product = new Product("Laptop", 850.00 , 5);

$repository->create($product);

$products = $repository->findAll();

foreach ($products as $product) {
    echo $product->getName() 
    . " _ "
    . number_format($product->getPrice(),2)
    . " _ "
    . $product->getQuantity()
    . "<br>" ;
}