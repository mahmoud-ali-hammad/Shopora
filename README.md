# Shopora

Shopora is a Laravel-based e-commerce web application for browsing and managing products, categories, carts, orders, and user accounts. It includes distinct client, admin, and super admin areas, with a clean storefront and role-based dashboard access.

## Features

### Client

-   Browse all products
-   Search and filter products
-   View product and category details
-   Register and log in
-   Manage profile
-   Add items to cart
-   Checkout and place orders
-   View order history

### Admin

-   Dashboard overview
-   Manage products
-   Manage categories
-   Manage brands
-   Manage orders
-   Manage customers

### Super Admin

-   Manage admin users
-   Access advanced administrative controls

## Tech Stack

-   **Backend:** Laravel, PHP
-   **Frontend:** Blade, JavaScript, CSS, SCSS, HTML
-   **Database:** PostgreSQL
-   **Architecture:** MVC
-   **Authentication:** Laravel auth with role-based access control

## Project Structure

```bash
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
└── Enums/

bootstrap/
config/
database/
├── factories/
├── migrations/
└── seeders/
public/
resources/
└── views/
routes/
storage/
tests/
```

## Pages & Main Areas

-   Home page
-   Products listing and product details
-   Categories listing and category details
-   Authentication pages
-   Client profile page
-   Cart and checkout flow
-   Orders page
-   Admin dashboard
-   Admin management pages

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/mahmoud-ali-hammad/Shopora.git
cd Shopora
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Copy environment file

```bash
cp .env.example .env
```

### 5. Generate app key

```bash
php artisan key:generate
```

### 6. Configure your database

Update `.env` with your database credentials.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=shopora
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 7. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 8. Start the development server

```bash
php artisan serve
```

The app will be available at:

```bash
http://127.0.0.1:8000
```

## Demo Accounts

If the seeders are enabled, you can use these demo accounts:

-   **Super Admin:** `superadmin@shopora.test`
-   **Admin:** `admin@shopora.test`
-   **Client:** `client@shopora.test`

Password for all demo accounts:

```text
password
```

## Routes

The application includes routes for:

-   Home
-   Products
-   Categories
-   Login / Register / Logout
-   Client profile
-   Cart
-   Checkout
-   Orders
-   Admin dashboard and management pages
-   Super admin management pages

## UI

The frontend uses a responsive e-commerce template styled with Bootstrap and custom Blade views.

## Architecture

Shopora follows Laravel’s MVC architecture:

```text
Client Request
    ↓
Routes
    ↓
Controllers
    ↓
Models / Eloquent
    ↓
Database
```

## Notes

-   This project currently looks like a working e-commerce platform rather than just a starter template.
-   The storefront is designed for electronics, clothing, and food products.
-   Role-based access is used to separate client and admin areas.
