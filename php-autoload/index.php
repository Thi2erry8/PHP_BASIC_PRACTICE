<?php 
     
     require_once __DIR__ . "/vendor/autoload.php";

     use App\Models\Product;


     $Product = new Product("Laptop", 850.00);

     echo $Product->getDetails();