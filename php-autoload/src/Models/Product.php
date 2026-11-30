<?php
    
   namespace App\Models;

use InvalidArgumentException;

    class Product {

        private string $name ;
        private float $price ;
        private int $quantity ;

        public function __construct(string $name , float $price ,int $quantity)
        {   

           if (trim($name) == " ") {
                throw new InvalidArgumentException("name can't be empty");
            }elseif ($price || $quantity < 0) {
                throw new InvalidArgumentException("Price or quantity must be greater than 0");
            }

            
            $this->name = $name ;
            $this->price = $price ;
            $this->quantity = $quantity;
        }

        public function getName(): float{
            return $this->name;
        }

        public function getPrice(): float{
            return $this->price;
        }
         
        public function getQuantity(): int{
            return $this->quantity;
        }
    }