# Social Commerce Marketplace API

A robust and scalable backend API for a Social Commerce Marketplace, built with Laravel. This API handles everything from user authentication to product management, ordering, real-time chat, and admin dashboards.

## Features

- **Authentication & Authorization**: Secure login and registration using Laravel Sanctum.
- **User Management**: Profile updates and password management.
- **Product Catalog**: List, search, and manage products (create, update, delete for sellers).
- **Shopping Cart**: Add items, update quantities, and remove items.
- **Checkout & Orders**: Checkout process with voucher support, order tracking, and status updates.
- **Transactions & History**: Track buyer transaction history and seller sales history.
- **Seller Dashboard**: Specialized endpoints for sellers to manage their products and orders.
- **Admin Panel**: Dashboard statistics and management of users, products, and orders.
- **Reviews**: Product rating and review system.
- **Real-time Chat**: Messaging system between users.
- **Vouchers**: Discount voucher validation and application.

## Tech Stack

- **Framework**: [Laravel 10](https://laravel.com/)
- **Language**: PHP 8.1+
- **Authentication**: Laravel Sanctum

## API Documentation

The complete API documentation is available in the `openapi.yaml` file included in the repository. You can view it using any OpenAPI/Swagger viewer (like Swagger UI, Redoc, or Postman).

### Key Endpoints

- **Auth**: `/api/auth/register`, `/api/auth/login`, `/api/auth/logout`
- **Users**: `/api/user`, `/api/user/password`
- **Products**: `/api/products`
- **Cart**: `/api/cart`
- **Checkout**: `/api/checkout`
- **Orders**: `/api/orders`
- **Seller**: `/api/seller/products`, `/api/seller/orders`
- **Admin**: `/api/admin/dashboard`, `/api/admin/users`
- **Chat**: `/api/chats`

## Getting Started

### Prerequisites

- PHP >= 8.1
- Composer
- A local server (e.g., Laragon, XAMPP) or Laravel Sail/Valet
- Database (MySQL/PostgreSQL)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/TheNoir01/Social-Commerce-Marketplace-api.git
   cd Social-Commerce-Marketplace-api
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   ```
   Configure your database credentials and other necessary settings in the `.env` file.

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations (and Seeders if available)**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the Development Server**
   ```bash
   php artisan serve
   ```
   The API will be available at `http://localhost:8000/api`.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
