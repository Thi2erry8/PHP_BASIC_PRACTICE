<?php

    namespace App\Models;
     
    class Category {
        private string $name;

       public function __construct(string $name)
       {
         return $this->name = $name;
       }

       public function getName(): string{
         return "le nom : " . $this->name ;
       }
    }