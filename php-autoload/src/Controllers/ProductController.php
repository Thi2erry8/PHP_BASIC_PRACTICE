<?php 

     namespace App\Controllers;
     use App\Repositories\ProductRepository;

     class ProductController {
        private ProductRepository $productRepository;

        public function __construct(ProductRepository $productRepository)
        {
            $this->productRepository = $productRepository;
        }

        public function index():void {
            
            $Repository = $this->productRepository;
            
            $products = $Repository->findAll();

            require __DIR__ ."/../../views/products/index.php";
        }
     }