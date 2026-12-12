<h1>Modifier un produit</h1>

<form action="/products/update/<?= $product->getId() ?>" method="POST">

    <label>Nom</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product->getName() , ENT_QUOTES, 'UTF-8') ?>" required>

    <label>Prix</label>
    <input type="number" name="price" step="0.01"
        value="<?= htmlspecialchars($product->getPrice() , ENT_QUOTES, 'UTF-8') ?>" required>

    <label>Quantite</label>
    <input type="number" name="quantity" value="<?= $product->getQuantity() ?>" required>

    <button type="submit">Modifier</button>
</form>