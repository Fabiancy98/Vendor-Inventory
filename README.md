# Losode Multi-Vendor API

A production-ready RESTful API for a Multi-Vendor Product & Inventory Management System built with Laravel 13.

## Features

- **JWT Authentication** using `php-open-source-saver/jwt-auth`
- **Swagger/OpenAPI 3.0 Documentation** using `darkaonline/l5-swagger`
- **Redis Caching** with tag invalidation and TTLs
- **Docker + Docker Compose** for local development
- **PHPUnit Feature Tests** with RefreshDatabase trait
- **Service/Repository Pattern** with pessimistic locking
- **Soft Deletes** and UUID primary keys
- **Custom Exception Handling**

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
    docker-compose up -d
    ```

2. **Run migrations inside the container**

    ```bash
    docker-compose exec app php artisan migrate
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

- `POST /api/auth/register` - Register a new vendor
- `POST /api/auth/login` - Login a vendor
- `POST /api/auth/logout` - Logout (requires authentication)
- `POST /api/auth/refresh` - Refresh JWT token (requires authentication)
- `GET /api/auth/me` - Get authenticated vendor profile (requires authentication)

#### Public Products

- `GET /api/products` - List all active products (public)
- `GET /api/products/{id}` - Get a single active product (public)

#### Vendor Products (requires authentication)

- `POST /api/vendor/products` - Create a new product
- `GET /api/vendor/products` - List vendor's products
- `GET /api/vendor/products/{id}` - Get a single product
- `PUT /api/vendor/products/{id}` - Update a product
- `DELETE /api/vendor/products/{id}` - Delete a product

#### Vendor Orders (requires authentication)

- `POST /api/vendor/orders` - Create a new order
- `GET /api/vendor/orders` - List vendor's orders
- `GET /api/vendor/orders/{id}` - Get a single order
- `PUT /api/vendor/orders/{id}/status` - Update order status

## Testing

Run the feature tests:

```bash
php artisan test
```

Tests use SQLite in-memory database and array cache driver to avoid external dependencies.

## Project Structure

```
app/
├── Http/
│   ├── Controllers/     # API Controllers with Swagger annotations
│   ├── Requests/        # Form Request validation classes
│   └── Resources/       # API Resource transformers
├── Models/             # Eloquent models with relationships
├── Repositories/       # Repository pattern implementations
├── Services/           # Business logic layer
└── Exceptions/         # Custom exception handlers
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

### Docker Ports

- **Nginx**: 8000:80
- **MySQL**: 3307:3306
- **Redis**: 6380:6379

## License

The MIT License (MIT). Please see License File for more information.
