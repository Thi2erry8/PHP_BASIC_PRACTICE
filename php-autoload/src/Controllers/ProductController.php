<?php 

     namespace App\Controller;
     use App\Repositories\ProductRepository;

     class ProductController {
        private ProductRepository $productRepository;

        public function __construct(ProductRepository $productRepository)
        {
            $this->productRepository = $productRepository;
        }

        public function index():void {
            
            $Repository = $this->productRepository;
            
            $product = $Repository->findAll();

            require __DIR__ ."/../../views/productsindex.php";
        }
     }