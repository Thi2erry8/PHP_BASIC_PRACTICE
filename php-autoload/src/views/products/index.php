<?php
    
    foreach($products as $product){
        echo htmlspecialchars($product->getName());
        echo $product->getPrice();
        echo $product->getQuantity();
    }