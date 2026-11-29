# CocoConnect

A web-based multi-vendor e-commerce marketplace and local product discovery platform connecting customers with local coconut-product producers in **San Pablo City, Laguna, Philippines**.

---

## Overview

CocoConnect streamlines product discovery, merchant onboarding, online ordering, and marketplace oversight for coconut-derived goods. The application is built with an **Object-Oriented PHP** layered architecture (`Contracts`, `Core`, `Models`, `Policies`, `Repositories`, `Services`, `Controllers`, and `Views`), MySQL, HTML/CSS, and JavaScript.

---

## Key Features

### Customer
- Account registration, login, logout, and session-protected dashboards
- Browse approved coconut product listings and filter by active categories
- Shopping cart management (add items, update quantities, remove items)
- Transactional checkout supporting Cash on Delivery (COD) and simulated payment
- Order history tracking and verified product reviews for delivered purchases

### Seller
- Self-service seller application with business profile verification
- Create, update, and archive product listings (pricing, stock quantities, descriptions, and images)
- Manage incoming orders and update fulfillment statuses according to role policies

### Administrator
- Review, approve, or reject seller applications (`SellerProfile`)
- Moderate and approve pending product listings (`Product`)
- Create and toggle availability of product categories (`Category`)
- Monitor and manage orders across the entire marketplace

---

## Architecture & OOP Design

CocoConnect follows a clean separation of concerns backed by the four pillars of Object-Oriented Programming and standard design patterns:

- **Contracts (`src/Contracts/`):** `IdentifiableInterface`, `ValidatableInterface`, `NavigableRoleInterface`, `OrderActionPolicyInterface`
- **Core (`src/Core/`):** Singleton `Application`, `DatabaseConnection` (PDO), `SessionManager` (auth & CSRF protection), `BaseEntity`, `BaseRepository`, `AbstractController`, immutable `Money` value object (integer-cent arithmetic), and `AuthException`
- **Models (`src/Models/`):** `AbstractUser` extended by `CustomerUser`, `SellerUser`, and `AdminUser` (instantiated via `UserFactory`), plus `SellerProfile`, `Category`, `Product`, `CartItem`, `Order`, `OrderItem`, and `Review`
- **Policies (`src/Policies/`):** Strategy pattern (`AbstractOrderPolicy`, `CustomerOrderPolicy`, `SellerOrderPolicy`, `AdminOrderPolicy`) enforcing role-based order status transitions
- **Repositories (`src/Repositories/`):** Prepared SQL queries, row locking (`ForUpdate`), and PDO transactions across 7 concrete repositories
- **Services (`src/Services/`):** Business logic and atomic checkout workflows (`AuthService`, `SellerService`, `CategoryService`, `ProductService`, `CartService`, `CheckoutService`, `OrderService`, `ReviewService`)
- **Controllers & Views (`src/Controllers/`, `src/Views/`, `templates/`):** 17 role-specific controllers extending `AbstractController` and rendered via `MarketplaceRenderer`

---

## Project Structure

```text
CocoConnect/
├── admin/                  # Admin route entry points
├── assets/                 # Stylesheets and static assets
├── config/                 # Database and environment configurations
├── customer/               # Customer route entry points
├── includes/               # Bootstrap and helper scripts
├── migrations/             # SQL database migrations
├── seller/                 # Seller route entry points
├── src/
│   ├── Contracts/          # Interfaces
│   ├── Controllers/        # HTTP controllers
│   ├── Core/               # Singletons, base classes, Money, SessionManager
│   ├── Models/             # Domain entities & UserFactory
│   ├── Policies/           # Role-based order transition policies
│   ├── Repositories/       # Data access layer (PDO)
│   ├── Services/           # Business logic layer
│   ├── Views/              # View renderer
│   └── autoload.php        # PSR-4 class autoloader
├── templates/              # HTML presentation templates (admin, customer, seller, shop)
├── database.sql            # Local database schema
├── index.php               # Landing page
└── shop.php                # Storefront entry point
