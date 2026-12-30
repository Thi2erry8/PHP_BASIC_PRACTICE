<?php 

     namespace App\Controllers;
     use App\Repositories\ProductRepository;
     use App\Models\Product;
     use App\Security\CSRF;
     use InvalidArgumentException;

     class ProductController {
        private ProductRepository $productRepository;

        public function __construct(ProductRepository $productRepository)
        {
            $this->productRepository = $productRepository;
        }

        public function index():void {
            
            $products = $this->productRepository->findAll();

            require __DIR__ ."/../views/products/index.php";
        }

       
       
        
public function create(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim($_POST['name'] ?? '');
        $price = $_POST['price'] ?? '';
        $quantity = $_POST['quantity'] ?? '';

        if ($name === '') {
            throw new InvalidArgumentException("Name is required");
        }

        if (!is_numeric($price) || (float) $price < 0) {
            throw new InvalidArgumentException("Invalid price");
        }

        $validatedQuantity = filter_var($quantity, FILTER_VALIDATE_INT);

        if ($validatedQuantity === false || $validatedQuantity < 0) {
            throw new InvalidArgumentException("Invalid quantity");
        }

        $product = new Product(
            $name,
            (float) $price,
            $validatedQuantity
        );

        $this->productRepository->create($product);

        header("Location: /PHP_BASIC_PRACTICE/public/products");
        exit;
    }

    require __DIR__ . "/../views/products/create.php";
}


      public function edit(int $id): void
     {
    $product = $this->productRepository->findById($id);

    if ($product === null) {
        http_response_code(404);
        echo "Produit introuvable";
        return;
    }

    require __DIR__ . "/../../views/products/edit.php";
    }
       
    public function update(int $id): void
    {   
        $existingProduct = $this->productRepository->findById($id);
        
        if($existingProduct === null){
            http_response_code(404);
            echo "Produit introuvale";
            return;
        }
        
        

        if($_SERVER['REQUEST_METHOD'] === "POST"){
           $name = $_POST['name'];
           $price = $_POST['price'];
           $quantity = $_POST['quantity'];

        if ($name === '') {
        throw new InvalidArgumentException("Name is required");
    }

    if (!is_numeric($price) || (float) $price < 0) {
        throw new InvalidArgumentException("Invalid price");
    }

    $validatedQuantity = filter_var($quantity, FILTER_VALIDATE_INT);

    if ($validatedQuantity === false || $validatedQuantity < 0) {
        throw new InvalidArgumentException("Invalid quantity");
    }


           $product = new Product($name,$price,$quantity,$id);
           $this->productRepository->update($product);

        }
    }

    public function destroy(int $id): void{
    
    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        return;   
    }
    
    $token = $_POST['csrf_token'] ?? '';
   if(!CSRF::verifyToken($token)){
      http_response_code(403);
      exit("Token CSRF invalide");   
    }
        
    $existingProduct = $this->productRepository->findById($id);
        
        if($existingProduct === null){
            http_response_code(404);
            echo "Produit introuvale";
            return;
        }
    
    

      $this->productRepository->delete($id);

      header("Location: /PHP_BASIC_PRACTICE/public/products");
      exit;
    }
    
    

     }

     