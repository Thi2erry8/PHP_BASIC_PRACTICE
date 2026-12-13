<?php
    
    foreach($products as $product){
        echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8');
        echo htmlspecialchars((string) $product->getPrice(), ENT_QUOTES, 'UTF-8');
        echo htmlspecialchars((string) $product->getQuantity(), ENT_QUOTES, 'UTF-8');
    }

    ?>

<form action="/products/delete/<?= $product->getId() ?>" method="POST">
    <button type="submit">Supprimer</button>
</form>