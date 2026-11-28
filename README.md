# BLe-Smart Shop

An e-commerce platform for BLe-Smart, based in Bafoussam, Cameroon.
Built with **Laravel 12**, Bootstrap 5, and MySQL.

---

## Tech Stack

| Layer      | Technology                              |
| ---------- | --------------------------------------- |
| Framework  | Laravel 12 (PHP 8.2)                    |
| Database   | MySQL 8 (Eloquent ORM)                  |
| CSS        | Bootstrap 5.1.3 · Font Awesome 5 (Vite) |
| JS         | jQuery 3.6 · Owl Carousel · Bootstrap 5 |
| Build tool | Vite 7                                  |

---

## Features

- Product catalogue with categories: Top Sale, Special Price, New Arrivals, Fairly Used
- Multi-image product gallery with size options
- Shopping cart with quantity management (AJAX)
- Wishlist with save-for-later and move-to-cart
- WhatsApp-based order confirmation flow
- User registration and login (session auth)
- Admin panel: products CRUD, orders management, user management

---

## Local Setup

```bash
# 1. Clone and install
git clone <repo-url> blesmart
cd blesmart
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Configure database in .env
# DB_HOST / DB_DATABASE / DB_USERNAME / DB_PASSWORD

# 4. Run migrations (creates all tables)
php artisan migrate

# 5. Seed a default admin account (admin / password)
php artisan db:seed

# 6. Create storage symlink
php artisan storage:link

# 7. Build front-end assets
npm run build          # production
npm run dev            # Vite HMR for development

# 8. Serve
php artisan serve
```

---

## Production Deployment (cPanel / Hostinger)

1. In cPanel → **Domains**, set the document root to:
    ```
    /home/hemijadf/blesmart/public
    ```
2. Push to the connected Git repository — the `.cpanel.yml` auto-deploy script will:
    - Copy files to `~/blesmart/`
    - Run `composer install --no-dev`
    - Build assets with Vite
    - Cache config, routes, and views

3. Set the following in `~/blesmart/.env` on the server:
    ```
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://yourdomain.com
    ```

---

## Directory Structure

```
blesmart/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Route controllers
│   │   └── Middleware/       # AdminMiddleware
│   ├── Models/               # Eloquent models
│   └── Providers/            # AppServiceProvider (view composer)
├── database/
│   ├── migrations/           # 8 migration files (full schema)
│   └── seeders/              # Admin user seeder
├── public/                   # Web root (document root points here)
│   ├── assets/               # Banners, logos, placeholder images
│   ├── build/                # Vite-compiled CSS + JS (auto-generated)
│   └── storage -> ../storage/app/public
├── resources/
│   ├── css/app.css           # Bootstrap + Font Awesome + custom styles
│   ├── js/app.js             # Bootstrap JS entry
│   └── views/                # Blade templates
│       ├── layouts/          # app.blade.php, admin.blade.php
│       ├── home/             # Home page (5 product sections)
│       ├── products/         # Product detail page
│       ├── cart/             # Cart + wishlist + orders
│       ├── auth/             # Login, register
│       ├── pages/            # About/delivery, privacy/terms
│       ├── admin/            # Dashboard, products, orders, users
│       └── partials/         # Reusable product card
└── routes/web.php            # 35 routes
```

---

## Admin Access

Default seeded admin: **username:** `admin` **password:** `password`

> Change the password immediately after first login.
