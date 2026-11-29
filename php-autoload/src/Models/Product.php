<?php
    
   namespace App\Models;

    class Product {

        private string $name ;
        private float $price ;

        public function __construct(string $name , float $price)
        {
            $this->name = $name ;
            $this->price = $price ;
        }

        public function getDetails(): string {
            return "nom : " . $this->name . "<br>" . "price : " . $this->price ;
        }
         
        public function getPrice(): float{
            return $this->price;
        }
    }