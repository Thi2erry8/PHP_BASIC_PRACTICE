<?php

    namespace App\Repositories ;

    use App\Models\Product;
    use PDO;

    /* require_once __DIR__ . "/config/databse.php"; */
     
     class ProductRepository {
           
           private PDO $pdo;

        public function __construct(PDO $pdo)
        {
          $this->pdo = $pdo;
        }

        public function findAll(): array{
           $stmt = $this->pdo->prepare('SELECT * FROM products');
           $stmt->execute();

           $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

           $products = [] ;

           foreach($rows as $row){
            $products[] = new Product($row["name"],
            (float)$row["price"],
            (int) $row["quantity"],
            (int) $row["id"]
            );
           }
           
           return $products ;
        }

        public function create(Product $product): void{

          $stmt = $this->pdo->prepare("INSERT INTO products( name , price , quantity)
                                       VALUES(?,?,?)");
          
          $stmt->execute([
            $product->getName(),
            $product->getPrice(),
            $product->getQuantity()
          ]);
        }

        public function findById(int $id): ?Product{
          $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id=?");
          $stmt->execute([$id]);

          $row = $stmt->fetch(PDO::FETCH_ASSOC);
          
          if(!$row){
            return null;
          }


          $product = new Product(
            $row['name'],
            (float)$row['price'],
            (int)$row['quantity'],
            (int)$row['id']
          );

          return $product;
         }

         public function update(Product $product): void
         {
           $stmt = $this->pdo->prepare("UPDATE products SET name = ? , price = ? , quantity = ? WHERE id = ?");
           $stmt->execute([
            $product->getName(),
            $product->getPrice(),
            $product->getQuantity(),
            $product->getId()
           ]);
     }
        

        public function delete(int $id): void
      {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
      }


     }