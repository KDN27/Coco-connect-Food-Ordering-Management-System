<?php

declare(strict_types=1);

if (!isset($view)) {
    http_response_code(403);
    exit;
}
?>
<section class="market-panel">
    <h2>Add a category</h2>
    <form class="market-form" method="post" action="<?= $view->escape($view->url('admin/categories.php')) ?>">
        <?= $view->csrfField() ?>
        <input type="hidden" name="action" value="create">
        <label>Name <input name="name" required minlength="2" maxlength="100"></label>
        <label>Description <textarea name="description" maxlength="60000"></textarea></label>
        <p class="market-muted">A URL-safe slug will be generated from the name.</p>
        <button class="market-button" type="submit">Create category</button>
    </form>
</section>
<section class="market-panel">
    <h2>Categories</h2>
    <?php if ($categories === []): ?>
        <p>No categories have been created.</p>
    <?php else: ?>
        <div class="market-table-wrap">
            <table class="market-table">
                <thead><tr><th>Name</th><th>Slug</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= $view->escape($category->getName()) ?></td>
                        <td><?= $view->escape($category->getSlug()) ?></td>
                        <td><?= $category->isActive() ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <form method="post" action="<?= $view->escape($view->url('admin/categories.php')) ?>">
                                <?= $view->csrfField() ?>
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="category_id" value="<?= (int) $category->getId() ?>">
                                <button class="market-button secondary" type="submit">
                                    <?= $category->isActive() ? 'Deactivate' : 'Activate' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
