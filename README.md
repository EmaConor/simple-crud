# CRUD Product Manager

A web application built with Laravel 12 for managing products. Create, read, update, and delete products with a clean Bootstrap 5 interface. Supports both SQLite and MySQL databases.

[Leer en espanol](README.es.md)

---

## Features

- Full CRUD for products (name, price, description)
- Server-side validation with error feedback
- Flash success messages after operations
- Inline update via Bootstrap modals
- Responsive Bootstrap 5 UI
- SQLite and MySQL support (configurable via `.env`)
- Vite-based asset bundling

## Requirements

- PHP >= 8.2
- [Composer](https://getcomposer.org/)
- Node.js and npm
- SQLite (default, no setup) **or** MySQL 8.0+ (optional)

## Installation

### 1. Clone the repository

```bash
git clone <repository-url> crud-product-manager
cd crud-product-manager
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment configuration

Copy the example environment file:

```bash
copy .env.example .env
```

Open `.env` and configure your database:

**Option A -- SQLite (simplest)**

```
DB_CONNECTION=sqlite
```

SQLite requires no external server. The database file is created automatically at `database/database.sqlite` when you run migrations.

**Option B -- MySQL**

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud
DB_USERNAME=root
DB_PASSWORD=
```

Make sure the database (e.g. `crud`) already exists in your MySQL server.

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run database migrations

```bash
php artisan migrate
```

This creates all required tables (products, users, sessions, cache, jobs).

### 6. Install and build frontend assets

```bash
npm install
npm run build
```

### 7. Start the development server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## Environment Variables

| Variable | Description | Default |
|---|---|---|
| `APP_NAME` | Application name | `CRUD` |
| `APP_ENV` | Application environment | `local` |
| `APP_KEY` | 32-character random string (auto-generated) | *(empty)* |
| `APP_DEBUG` | Enable detailed error output | `true` |
| `APP_URL` | Base URL of the application | `http://localhost` |
| `DB_CONNECTION` | Database driver (`sqlite` or `mysql`) | `sqlite` |
| `DB_HOST` | MySQL host | `127.0.0.1` |
| `DB_PORT` | MySQL port | `3306` |
| `DB_DATABASE` | MySQL database name | `crud` |
| `DB_USERNAME` | MySQL username | `root` |
| `DB_PASSWORD` | MySQL password | *(empty)* |

---

## Project Structure

```
├── app/
│   ├── Http/Controllers/ProductController.php   # CRUD logic
│   └── Models/Product.php                       # Product model
├── config/                                      # Laravel config files
├── database/
│   ├── migrations/                              # Table schemas
│   └── database.sqlite                          # SQLite database (if used)
├── resources/views/
│   ├── layouts/main.blade.php                   # Master layout
│   ├── index.blade.php                          # Home page
│   └── products/                                # CRUD views
├── routes/
│   └── web.php                                  # All application routes
├── .env.example                                 # Environment template
├── .env                                         # Your environment config
└── README.md                                    # This file
```

---

## Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/` | - | Home page |
| GET | `/products` | `read_products` | List all products |
| GET | `/products/create` | `create_product` | Show create form |
| POST | `/products/store` | `store_product` | Create a new product |
| PUT | `/products/{product}` | `update_product` | Update an existing product |
| DELETE | `/products/{product}` | `destroy_product` | Delete a product |

---

## Built With

- [Laravel 12](https://laravel.com/)
- [Bootstrap 5](https://getbootstrap.com/)
- [Vite](https://vitejs.dev/)
- SQLite / MySQL
