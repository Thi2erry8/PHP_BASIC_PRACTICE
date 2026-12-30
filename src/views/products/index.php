<?php

use App\Security\CSRF;


?>

<?php foreach ($products as $product): ?>

<p>
    <?= htmlspecialchars($product->getId(), ENT_QUOTES, 'UTF-8') ?>
    <?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?>
    <?= htmlspecialchars((string) $product->getPrice(), ENT_QUOTES, 'UTF-8') ?>
    <?= htmlspecialchars((string) $product->getQuantity(), ENT_QUOTES, 'UTF-8') ?>
</p>

<form action="/PHP_BASIC_PRACTICE/public/products/delete/<?= $product->getId() ?>" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Supprimer</button>
</form>

<?php endforeach; ?>