<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;
use RuntimeException;

/**
 * Handles creation and availability toggling of marketplace categories.
 */
final class AdminCategoriesController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('admin');
        $categoryService = $this->app->categoryService();

        if ($this->isPost()) {
            $this->verifyCsrf();

            $action = $_POST['action'] ?? '';
            $action = is_string($action) ? $action : '';

            if ($action === 'toggle') {
                $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
                if (!$categoryId) {
                    $this->flashRedirect('admin/categories.php', 'Choose a valid category.', 'error');
                }

                $categoryService->toggleAvailability((int) $categoryId);
                $this->flashRedirect('admin/categories.php', 'Category availability updated.');
            }

            if ($action !== 'create') {
                $this->flashRedirect('admin/categories.php', 'Invalid category action.', 'error');
            }

            $name = $_POST['name'] ?? '';
            $name = is_string($name) ? trim($name) : '';
            $description = $_POST['description'] ?? '';
            $description = is_string($description) ? trim($description) : '';

            try {
                $categoryService->createCategory($name, $description);
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $this->flashRedirect('admin/categories.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('admin/categories.php', 'Category created.');
        }

        $categories = $this->app->categories()->getAllOrdered();

        $this->renderTemplate('Category management', $user, 'admin/categories.php', [
            'categories' => $categories,
        ]);
    }
}
