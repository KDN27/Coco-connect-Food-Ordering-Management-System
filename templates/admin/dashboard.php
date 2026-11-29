<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<section class="market-grid">
    <?php foreach ($counts as $label => $count): ?>
        <article class="market-card">
            <h2><?= $view->escape(ucfirst($label)) ?></h2>
            <p><?= (int) $count ?></p>
        </article>
    <?php endforeach; ?>
</section>
<section class="market-panel">
    <h2>Marketplace management</h2>
    <div class="market-actions">
        <a class="market-button" href="<?= $view->escape($view->url('admin/sellers.php')) ?>">Review sellers</a>
        <a class="market-button secondary" href="<?= $view->escape($view->url('admin/products.php')) ?>">Review products</a>
        <a class="market-button secondary" href="<?= $view->escape($view->url('admin/categories.php')) ?>">Manage categories</a>
        <a class="market-button secondary" href="<?= $view->escape($view->url('admin/orders.php')) ?>">Manage orders</a>
    </div>
</section>
