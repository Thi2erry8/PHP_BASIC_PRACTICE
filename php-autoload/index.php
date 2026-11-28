<?php 
     
     require_once __DIR__ . "/vendor/autoload.php";

     use App\Models\Product;
     use App\Services\ProductServices;


     $product = new Product("Laptop", 850.00);

     $productServices = new ProductServices();

     echo $productServices->showProduct($product);