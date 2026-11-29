<?php 
     
     require_once __DIR__ . "/vendor/autoload.php";

     use App\Models\Product;
     use App\Services\ProductServices;
     use App\Models\Category;


     $category = new Category("Electronics");
     echo $category->getName();