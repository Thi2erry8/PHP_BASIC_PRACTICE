<?php 

     namespace App\Controllers;
     use App\Repositories\ProductRepository;
     use App\Models\Product;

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

        public function create(){
            if($_SERVER['REQUEST_METHOD']){
                $name = $_POST['name'];
                $price = $_POST['price'];
                $quantity = $_POST['quantity'];

                $product = new Product($name , $price, $quantity) ;

                $this->productRepository->create($product);

                header("Location: /products");
                exit;
            }
        }
     }