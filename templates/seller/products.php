<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<section class="market-panel">
    <h2>Add a listing</h2>
    <?php if ($categories === []): ?>
        <p>There are no active categories yet. Contact an administrator.</p>
    <?php else: ?>
        <form class="market-form" method="post" action="<?= $view->escape($view->url('seller/products.php')) ?>">
            <?= $view->csrfField() ?>
            <input type="hidden" name="action" value="save">
            <label>Product name <input name="name" required minlength="2" maxlength="150"></label>
            <label>Description <textarea name="description" required maxlength="60000"></textarea></label>
            <label>Category
                <select name="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category->getId() ?>"><?= $view->escape($category->getName()) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Price (PHP) <input name="price" type="number" min="0.01" step="0.01" required></label>
            <label>Stock <input name="stock" type="number" min="0" step="1" required value="0"></label>
            <label>Local image path (optional)
                <input name="image_path" maxlength="255" placeholder="assets/products/item.jpg">
            </label>
            <button class="market-button" type="submit">Submit listing for approval</button>
        </form>
    <?php endif; ?>
</section>

<section class="market-panel">
    <h2>Your listings</h2>
    <?php if ($products === []): ?>
        <p>No listings yet.</p>
    <?php else: ?>
        <div class="market-table-wrap">
            <table class="market-table">
                <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= $view->escape($product->getName()) ?>
                            <?php if ($product->getRejectionReason()): ?><p class="market-muted"><?= $view->escape((string) $product->getRejectionReason()) ?></p><?php endif; ?>
                        </td>
                        <td><?= $view->escape((string) $product->getCategoryName()) ?></td>
                        <td>₱<?= $view->escape($view->money($product->getPrice())) ?></td>
                        <td><?= $product->getStock() ?></td>
                        <td><?= $view->escape(ucfirst($product->getStatus())) ?></td>
                        <td>
                            <details>
                                <summary>Edit</summary>
                                <form class="market-form" method="post" action="<?= $view->escape($view->url('seller/products.php')) ?>">
                                    <?= $view->csrfField() ?>
                                    <input type="hidden" name="action" value="save">
                                    <input type="hidden" name="product_id" value="<?= (int) $product->getId() ?>">
                                    <label>Name <input name="name" required minlength="2" maxlength="150" value="<?= $view->escape($product->getName()) ?>"></label>
                                    <label>Description <textarea name="description" required maxlength="60000"><?= $view->escape($product->getDescription()) ?></textarea></label>
                                    <label>Category
                                        <select name="category_id" required>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?= (int) $category->getId() ?>" <?= (int) $category->getId() === $product->getCategoryId() ? 'selected' : '' ?>>
                                                    <?= $view->escape($category->getName()) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <label>Price (PHP) <input name="price" type="number" min="0.01" step="0.01" required value="<?= $view->escape($product->getPriceRaw()) ?>"></label>
                                    <label>Stock <input name="stock" type="number" min="0" step="1" required value="<?= $product->getStock() ?>"></label>
                                    <label>Local image path <input name="image_path" maxlength="255" value="<?= $view->escape((string) ($product->getImagePath() ?? '')) ?>"></label>
                                    <button class="market-button secondary" type="submit">Save and resubmit for approval</button>
                                </form>
                            </details>
                            <?php if ($product->getStatus() !== 'archived'): ?>
                                <form method="post" action="<?= $view->escape($view->url('seller/products.php')) ?>">
                                    <?= $view->csrfField() ?>
                                    <input type="hidden" name="action" value="archive">
                                    <input type="hidden" name="product_id" value="<?= (int) $product->getId() ?>">
                                    <button class="market-button secondary" type="submit">Archive</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
