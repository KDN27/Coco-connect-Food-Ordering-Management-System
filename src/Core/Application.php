<?php

declare(strict_types=1);

namespace CocoConnect\Core;

use CocoConnect\Repositories\CartRepository;
use CocoConnect\Repositories\CategoryRepository;
use CocoConnect\Repositories\OrderRepository;
use CocoConnect\Repositories\ProductRepository;
use CocoConnect\Repositories\ReviewRepository;
use CocoConnect\Repositories\SellerRepository;
use CocoConnect\Repositories\UserRepository;
use CocoConnect\Services\AuthService;
use CocoConnect\Services\CartService;
use CocoConnect\Services\CategoryService;
use CocoConnect\Services\CheckoutService;
use CocoConnect\Services\OrderService;
use CocoConnect\Services\ProductService;
use CocoConnect\Services\ReviewService;
use CocoConnect\Services\SellerService;
use CocoConnect\Views\MarketplaceRenderer;
use PDO;

/**
 * Application composition root encapsulating shared infrastructure,
 * repositories, and domain services.
 */
final class Application
{
    private static ?self $instance = null;

    private SessionManager $session;

    private ?PDO $pdo = null;

    private ?MarketplaceRenderer $renderer = null;

    private ?UserRepository $userRepository = null;

    private ?SellerRepository $sellerRepository = null;

    private ?CategoryRepository $categoryRepository = null;

    private ?ProductRepository $productRepository = null;

    private ?CartRepository $cartRepository = null;

    private ?OrderRepository $orderRepository = null;

    private ?ReviewRepository $reviewRepository = null;

    private ?AuthService $authService = null;

    private ?CartService $cartService = null;

    private ?CheckoutService $checkoutService = null;

    private ?OrderService $orderService = null;

    private ?SellerService $sellerService = null;

    private ?ProductService $productService = null;

    private ?CategoryService $categoryService = null;

    private ?ReviewService $reviewService = null;

    private function __construct()
    {
        $this->session = SessionManager::getInstance();
        $this->session->start();
    }

    public static function boot(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getSession(): SessionManager
    {
        return $this->session;
    }

    public function getDatabase(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = DatabaseConnection::getInstance();
        }

        return $this->pdo;
    }

    public function getRenderer(): MarketplaceRenderer
    {
        if ($this->renderer === null) {
            $this->renderer = new MarketplaceRenderer($this->session);
        }

        return $this->renderer;
    }

    public function users(): UserRepository
    {
        return $this->userRepository ??= new UserRepository($this->getDatabase());
    }

    public function sellers(): SellerRepository
    {
        return $this->sellerRepository ??= new SellerRepository($this->getDatabase());
    }

    public function categories(): CategoryRepository
    {
        return $this->categoryRepository ??= new CategoryRepository($this->getDatabase());
    }

    public function products(): ProductRepository
    {
        return $this->productRepository ??= new ProductRepository($this->getDatabase());
    }

    public function carts(): CartRepository
    {
        return $this->cartRepository ??= new CartRepository($this->getDatabase());
    }

    public function orders(): OrderRepository
    {
        return $this->orderRepository ??= new OrderRepository($this->getDatabase());
    }

    public function reviews(): ReviewRepository
    {
        return $this->reviewRepository ??= new ReviewRepository($this->getDatabase());
    }

    public function auth(): AuthService
    {
        return $this->authService ??= new AuthService($this->session, $this->users());
    }

    public function cartService(): CartService
    {
        return $this->cartService ??= new CartService($this->carts(), $this->products());
    }

    public function checkoutService(): CheckoutService
    {
        return $this->checkoutService ??= new CheckoutService(
            $this->carts(),
            $this->products(),
            $this->orders()
        );
    }

    public function orderService(): OrderService
    {
        return $this->orderService ??= new OrderService($this->orders(), $this->products());
    }

    public function sellerService(): SellerService
    {
        return $this->sellerService ??= new SellerService($this->sellers(), $this->users());
    }

    public function productService(): ProductService
    {
        return $this->productService ??= new ProductService($this->products(), $this->categories());
    }

    public function categoryService(): CategoryService
    {
        return $this->categoryService ??= new CategoryService($this->categories());
    }

    public function reviewService(): ReviewService
    {
        return $this->reviewService ??= new ReviewService($this->reviews());
    }
}
