# Shopora

Shopora is a backend e-commerce application built with Laravel following the MVC (Model-View-Controller) architecture. The project provides a robust foundation for managing an online electronics store, focusing on clean architecture, RESTful APIs, database design, and backend best practices.

---

## Features

### Customer

-   User authentication
-   User profile management
-   Browse products
-   Search products
-   Filter products by category
-   Shopping cart
-   Wishlist
-   Place orders
-   View order history

### Admin

-   Dashboard
-   Product management (CRUD)
-   Category management (CRUD)
-   Brand management (CRUD)
-   Inventory management
-   Order management
-   Customer management
-   Discount and coupon management

---

## Tech Stack

### Backend

-   Laravel
-   PHP 8+
-   MVC Architecture
-   Eloquent ORM
-   RESTful API

### Database

-   PostgreSQL

### Development Tools

-   Composer
-   Git
-   Docker
-   Herd
-   VS Code

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Providers/

bootstrap/

config/

database/
├── factories/
├── migrations/
└── seeders/

public/

resources/

routes/

storage/

tests/
```

---

## Installation

### Clone the repository

```bash
git clone https://github.com/mahmoud-ali-hammad/Shopora.git

cd Shopora
```

### Install PHP dependencies

```bash
composer install
```

### Install JavaScript dependencies

```bash
npm install
```

### Create environment file

```bash
cp .env.example .env
```

### Generate application key

```bash
php artisan key:generate
```

### Configure PostgreSQL

Update the `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=shopora
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Run migrations

```bash
php artisan migrate
```

### Start the development server

```bash
php artisan serve
```

The application will be available at:

```
http://127.0.0.1:8000
```

---

## API

The project exposes RESTful endpoints for:

-   Authentication
-   Products
-   Categories
-   Brands
-   Shopping Cart
-   Orders
-   Users
-   Admin Management

---

## Architecture

Shopora follows Laravel's MVC architecture.

```
Client
    │
    ▼
Routes
    │
    ▼
Controllers
    │
    ▼
Models (Eloquent)
    │
    ▼
PostgreSQL Database
```

---

## Project Goals

-   Build a scalable backend using Laravel
-   Apply MVC principles
-   Design a normalized relational database
-   Implement secure authentication and authorization
-   Follow RESTful API best practices
-   Write clean and maintainable code

---
