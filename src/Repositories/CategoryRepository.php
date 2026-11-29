<?php

declare(strict_types=1);

namespace CocoConnect\Repositories;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\BaseRepository;
use CocoConnect\Models\Category;

/**
 * Persistence repository for product categories.
 */
final class CategoryRepository extends BaseRepository
{
    protected function getTableName(): string
    {
        return 'categories';
    }

    protected function hydrate(array $row): BaseEntity
    {
        return new Category(
            (string) $row['name'],
            isset($row['slug']) && is_string($row['slug']) ? $row['slug'] : null,
            isset($row['description']) && is_string($row['description']) ? $row['description'] : null,
            (int) ($row['is_active'] ?? 1) === 1,
            isset($row['id']) ? (int) $row['id'] : null,
            isset($row['created_at']) && is_string($row['created_at']) ? $row['created_at'] : null
        );
    }

    /**
     * @return Category[]
     */
    public function getAllOrdered(): array
    {
        $rows = $this->fetchAll('SELECT id, name, slug, description, is_active FROM categories ORDER BY name');

        return array_map(fn (array $row): Category => $this->hydrate($row), $rows);
    }

    /**
     * @return Category[]
     */
    public function getActiveOrdered(): array
    {
        $rows = $this->fetchAll('SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name');

        return array_map(fn (array $row): Category => $this->hydrate($row), $rows);
    }

    public function isActiveCategory(int $categoryId): bool
    {
        return $this->fetchOne(
            'SELECT id FROM categories WHERE id = :id AND is_active = 1',
            ['id' => $categoryId]
        ) !== null;
    }

    public function createCategory(Category $category): int
    {
        $this->executeStatement(
            'INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)',
            [
                'name' => $category->getName(),
                'slug' => $category->getSlug(),
                'description' => $category->getDescription(),
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function toggleActive(int $categoryId): void
    {
        $this->executeStatement(
            'UPDATE categories SET is_active = IF(is_active = 1, 0, 1) WHERE id = :id',
            ['id' => $categoryId]
        );
    }
}
