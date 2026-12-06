# Blesmart

An e-commerce platform for Blesmart, based in Bafoussam, Cameroon.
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

## Production Deployment (cPanel / Namecheap)

### 1. Upload and extract

Run `npm run build` locally first, then zip and upload. After extracting on the server:

```bash
php artisan migrate --force
php artisan config:clear && php artisan cache:clear && php artisan view:clear && php artisan route:clear
php artisan storage:link
```

### 2. Required cPanel Cron Jobs

Go to **cPanel → Cron Jobs** and add these two entries (replace `/home/<user>/blesmart` with your actual path):

| When         | Command                                                                                                          | Purpose                                                      |
| ------------ | ---------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------ |
| Every minute | `* * * * * cd /home/<user>/blesmart && php artisan schedule:run >> /dev/null 2>&1`                               | Runs scheduled tasks (daily `visitor_logs` pruning at 02:00) |
| Every minute | `* * * * * cd /home/<user>/blesmart && php artisan queue:work --max-time=55 --stop-when-empty >> /dev/null 2>&1` | Processes queued jobs (Web Push notifications)               |

> Without the **queue cron**, push notifications queue silently but never deliver.  
> Without the **schedule cron**, the `visitor_logs` table grows without bound.

### 3. Web Push setup (first deploy only)

```bash
# Generate VAPID keys (run on the server)
php artisan webpush:generate-keys

# Copy the three printed lines into .env:
# VAPID_PUBLIC_KEY=...
# VAPID_PRIVATE_KEY=...
# VAPID_SUBJECT=https://yourdomain.com
```

### 4. Environment variables

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
SHOP_WHATSAPP_NUMBER=+237XXXXXXXXX
VAPID_PUBLIC_KEY=<generated>
VAPID_PRIVATE_KEY=<generated>
VAPID_SUBJECT=https://yourdomain.com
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
