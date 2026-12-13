<?php

use App\Controllers\ProductController;
use App\Models\Product;
     use App\Repositories\ProductRepository;


     require_once __DIR__ . "/../vendor/autoload.php";
     require_once __DIR__ . "/../src/config/database.php";
     
     $uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
     $method = $_SERVER['REQUEST_METHOD'];
     $segments = explode("/", trim($uri,"/"));

     
     $productRepository = new ProductRepository($pdo);

     $productController = new ProductController($productRepository);

     if (($segments[0] ?? '') === "products") {

    switch ($segments[1] ?? '') {

        case "":
            $productController->index();
            break;

        case "create":
            $productController->create();
            break;

        case "edit":
            $productController->edit((int)($segments[2] ?? 0));
            break;

        case "update":
            $productController->update((int)($segments[2] ?? 0));
            break;

        case "delete":
            $productController->destroy((int)($segments[2] ?? 0));
            break;

        default:
            http_response_code(404);
            echo "Page introuvable";
            break;
    }

} else {
    http_response_code(404);
    echo "Page introuvable";
}

     echo $uri;
     var_dump($segments);
     

   