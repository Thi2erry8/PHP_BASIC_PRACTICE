<?php

     ?>

<h1>Ajouter un produit</h1>

<form action="/PHP_BASIC_PRACTICE/public/products/create" method="POST">

    <label for="name">Nom du produit</label>
    <input type="text" name="name" id="name" required>

    <label for="price">Prix</label>
    <input type="number" name="price" id="price" step="0.01" min="0" required>

    <label for="quantity">Quantité</label>
    <input type="number" name="quantity" id="quantity" step="1" min="0" required>

    <button type="submit">Enregistrer</button>

</form>