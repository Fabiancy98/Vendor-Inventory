# Losode Multi-Vendor API

A production-ready RESTful API for a Multi-Vendor Product & Inventory Management System built with Laravel 13.

## Features

- **JWT Authentication** using `php-open-source-saver/jwt-auth`
- **Role-Based Access Control** using `spatie/laravel-permission` (vendor/guest roles)
- **Swagger/OpenAPI 3.1 Documentation** using `darkaonline/l5-swagger`
- **Redis Caching** with tag invalidation and TTLs
- **Docker + Docker Compose** for containerized development
- **PHPUnit Feature Tests** with RefreshDatabase trait
- **Service/Repository Pattern** for separation of concerns
- **Soft Deletes** on products
- **UUID primary keys** for all models
- **Custom Exception Handling** with try-catch in all controllers
- **Policy-based Authorization** using Laravel Gates

## Tech Stack

- **PHP**: 8.3+
- **Framework**: Laravel 13
- **Database**: MySQL 8.0
- **Cache/Session/Queue**: Redis 7
- **Authentication**: JWT (php-open-source-saver/jwt-auth)
- **API Documentation**: Swagger/OpenAPI 3.0 (darkaonline/l5-swagger)

## Installation

### Prerequisites

- PHP 8.3 or higher
- Composer
- MySQL 8.0
- Redis 7
- Docker & Docker Compose (optional, for containerized setup)

### Local Setup

1. **Clone the repository**

    ```bash
    git clone <repository-url>
    cd losode
    ```

2. **Install dependencies**

    ```bash
    composer install
    ```

3. **Copy environment file**

    ```bash
    cp .env.example .env
    ```

4. **Generate application key**

    ```bash
    php artisan key:generate
    ```

5. **Generate JWT secret**

    ```bash
    php artisan jwt:secret
    ```

6. **Configure environment variables**
   Edit `.env` and set your database and Redis credentials:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=losode_db
    DB_USERNAME=root
    DB_PASSWORD=

    REDIS_HOST=127.0.0.1
    REDIS_PORT=6379
    ```

7. **Run migrations**

    ```bash
    php artisan migrate
    ```

8. **Seed the database**

    ```bash
    php artisan db:seed
    ```

    This runs:
    - `RolePermissionSeeder` - Creates vendor and guest roles with permissions
    - `RoleSeeder` - Creates additional role definitions
    - `UserSeeder` - Creates sample users
    - `ProductSeeder` - Creates sample products

9. **Generate Swagger documentation**

    ```bash
    php artisan l5-swagger:generate
    ```

10. **Start the development server**
    ```bash
    php artisan serve
    ```

### Docker Setup

1. **Build and start containers**

    ```bash
    docker-compose up -d --build
    ```

    The Dockerfile automatically:
    - Sets storage permissions to 777
    - Generates the application key
    - Caches the configuration

2. **Run migrations and seeding inside the container**

    ```bash
    docker-compose exec app php artisan migrate --force
    docker-compose exec app php artisan db:seed
    docker-compose exec app php artisan l5-swagger:generate
    ```

3. **Access the application**
    - API: http://localhost:8000
    - Swagger UI: http://localhost:8000/api/documentation

## API Documentation

Swagger UI is available at: `http://localhost:8000/api/documentation`

### Authentication

Most endpoints require JWT authentication. Include the token in the Authorization header:

```
Authorization: Bearer {token}
```

### Endpoints

#### Authentication

- `POST /api/auth/register` - Register a new user (vendor or guest)
- `POST /api/auth/login` - Login a user (vendor or guest)
- `POST /api/auth/logout` - Logout (requires authentication)
- `POST /api/auth/refresh` - Refresh JWT token (requires authentication)
- `GET /api/auth/me` - Get authenticated user profile (requires authentication)

#### Public Products

- `GET /api/products` - List all active products (public)
- `GET /api/products/{product}` - Get a single active product (public)

#### Vendor Products (requires vendor role)

- `POST /api/vendor/products` - Create a new product
- `GET /api/vendor/products` - List vendor's own products
- `GET /api/vendor/products/{product}` - Get a single product
- `PUT /api/vendor/products/{product}` - Update a product
- `DELETE /api/vendor/products/{product}` - Delete a product

#### Guest Orders (requires guest role)

- `POST /api/orders` - Create a new order
- `GET /api/orders` - List own orders
- `GET /api/orders/{order}` - Get a single order

#### Vendor Orders (requires vendor role)

- `GET /api/vendor/orders` - List all orders for vendor's products
- `PUT /api/vendor/orders/{order}/status` - Update order status (confirmed/cancelled)

## Testing

Run the feature tests:

```bash
php artisan test
```

Tests use SQLite in-memory database and array cache driver to avoid external dependencies.

## Project Structure

```
app/
├── Exceptions/
│   └── Handler.php     # Global exception handler
├── Http/
│   ├── Controllers/     # API Controllers with Swagger annotations
│   │   ├── AuthController.php
│   │   ├── PublicProductController.php
│   │   ├── VendorOrderController.php
│   │   └── VendorProductController.php
│   ├── Middleware/     # Custom middleware
│   ├── Requests/       # Form Request validation classes
│   │   ├── LoginVendorRequest.php
│   │   ├── RegisterVendorRequest.php
│   │   ├── StoreOrderRequest.php
│   │   ├── StoreProductRequest.php
│   │   └── UpdateProductRequest.php
│   └── Resources/      # API Resource transformers
│       ├── OrderResource.php
│       ├── ProductResource.php
│       ├── UserResource.php
│       └── UserProfileResource.php
├── Models/             # Eloquent models with relationships
│   ├── Order.php
│   ├── Product.php
│   └── User.php
├── Policies/           # Authorization policies
│   ├── OrderPolicy.php
│   └── ProductPolicy.php
├── Repositories/       # Repository pattern implementations
│   ├── OrderRepository.php
│   ├── OrderRepositoryInterface.php
│   ├── ProductRepository.php
│   ├── ProductRepositoryInterface.php
│   ├── UserRepository.php
│   └── UserRepositoryInterface.php
└── Services/           # Business logic layer
    ├── AuthService.php
    ├── OrderService.php
    └── ProductService.php
```

## Configuration

### JWT Configuration

- **TTL**: 1440 minutes (24 hours)
- **Refresh TTL**: 20160 minutes (14 days)
- **Algorithm**: HS256

### Cache Configuration

- **Driver**: Redis
- **TTL**: 600 seconds (10 minutes) for product listings
- **Tag Invalidation**: Used for vendor-specific product caches

### Database

- **Primary Keys**: UUID (string) for all models
- **Soft Deletes**: Enabled on Product model
- **Relationships**:
    - User hasMany Products (as vendor)
    - User hasMany Orders (as guest)
    - Product belongsTo User (vendor)
    - Product hasMany Orders
    - Order belongsTo Product
    - Order belongsTo User (guest)

### Authorization

- **Roles**: vendor, guest (using Spatie Laravel Permission)
- **Policies**: ProductPolicy, OrderPolicy
- **Middleware**: auth, role:vendor, role:guest

### Docker Ports

- **Nginx**: 8000:80
- **MySQL**: 3307:3306
- **Redis**: 6381:6379

## License

The MIT License (MIT). Please see License File for more information.
