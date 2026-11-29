<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Models\Category;
use CocoConnect\Repositories\CategoryRepository;
use PDOException;
use RuntimeException;

/**
 * Application service coordinating marketplace category creation and activation.
 */
final class CategoryService
{
    private CategoryRepository $categories;

    public function __construct(CategoryRepository $categories)
    {
        $this->categories = $categories;
    }

    public function createCategory(string $name, string $description): void
    {
        $category = new Category($name, null, $description);
        $category->validate();

        try {
            $this->categories->createCategory($category);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                throw new RuntimeException(
                    'A category with that name or generated slug already exists.',
                    0,
                    $exception
                );
            }
            error_log('CocoConnect category creation error: ' . $exception->getMessage());
            throw new RuntimeException('The category could not be created.', 0, $exception);
        }
    }

    public function toggleAvailability(int $categoryId): void
    {
        $this->categories->toggleActive($categoryId);
    }
}
