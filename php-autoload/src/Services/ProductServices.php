<?php

    namespace App\Services ;
    use App\Models\Product;
     
     class ProductServices {
           
           public function showProduct(Product $product):string{
             return $product->getDetails();
           }

           public function showProductPrice(Product $product): string
           { 
              return "prix : " . $product->getPrice();
           }
     }