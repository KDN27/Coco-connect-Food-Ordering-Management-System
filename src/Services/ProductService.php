<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Models\Product;
use CocoConnect\Repositories\CategoryRepository;
use CocoConnect\Repositories\ProductRepository;
use InvalidArgumentException;
use RuntimeException;

/**
 * Application service coordinating product listings, archival, and admin moderation.
 */
final class ProductService
{
    private ProductRepository $products;

    private CategoryRepository $categories;

    public function __construct(ProductRepository $products, CategoryRepository $categories)
    {
        $this->products = $products;
        $this->categories = $categories;
    }

    /**
     * @param array<string, mixed> $input
     */
    public function saveListing(int $sellerId, ?int $productId, array $input): void
    {
        $name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
        $description = is_string($input['description'] ?? null) ? trim($input['description']) : '';
        $price = is_string($input['price'] ?? null) ? trim($input['price']) : '';
        $stock = filter_var($input['stock'] ?? null, FILTER_VALIDATE_INT);
        $categoryId = filter_var($input['category_id'] ?? null, FILTER_VALIDATE_INT);
        $imagePath = is_string($input['image_path'] ?? null) ? trim($input['image_path']) : '';

        if ($stock === false || !$categoryId) {
            throw new InvalidArgumentException('Check the product fields and use a local relative image path.');
        }

        $product = new Product(
            $sellerId,
            (int) $categoryId,
            $name,
            $description,
            $price,
            (int) $stock,
            $imagePath,
            'pending',
            null,
            null,
            null,
            0,
            null,
            $productId
        );
        $product->validate();

        if (!$this->categories->isActiveCategory((int) $categoryId)) {
            throw new RuntimeException('Choose an active category.');
        }

        if ($productId !== null) {
            $this->products->updateAndResetApproval($product);
        } else {
            $this->products->createProduct($product);
        }
    }

    public function archiveListing(int $sellerId, int $productId): void
    {
        $this->products->archiveForSeller($productId, $sellerId);
    }

    public function reviewListing(int $productId, string $action, int $reviewerId, string $reason): string
    {
        $reason = trim($reason);

        if ($productId <= 0 || !in_array($action, ['approve', 'reject'], true) || mb_strlen($reason, 'UTF-8') > 500) {
            throw new InvalidArgumentException('Invalid listing review action.');
        }

        $newStatus = $action === 'approve' ? 'approved' : 'rejected';
        $storedReason = $action === 'reject' && $reason !== '' ? $reason : null;

        if (!$this->products->reviewListing($productId, $newStatus, $reviewerId, $storedReason)) {
            throw new RuntimeException('Listing is no longer pending or its seller is not approved.');
        }

        return $newStatus;
    }
}
