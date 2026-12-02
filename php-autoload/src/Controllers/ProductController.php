<?php 

     namespace App\Controllers;
     use App\Repositories\ProductRepository;
     use App\Models\Product;
     use InvalidArgumentException;

     class ProductController {
        private ProductRepository $productRepository;

        public function __construct(ProductRepository $productRepository)
        {
            $this->productRepository = $productRepository;
        }

        public function index():void {
            
            $products = $this->productRepository->findAll();

            require __DIR__ ."/../../views/products/index.php";
        }

        public function create(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    // Validation du nom
    if ($name === '') {
        throw new InvalidArgumentException("Name is required");
    }

    // Validation du prix
    if (!is_numeric($price) || (float) $price < 0) {
        throw new InvalidArgumentException("Invalid price");
    }

    // Validation de la quantité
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

    header("Location: /products");
    exit;
}
     }