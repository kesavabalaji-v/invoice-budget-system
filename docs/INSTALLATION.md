# Installation Guide

Complete setup instructions for the **Invoice & Budget Management System** (Laravel 12).

---

## 1. Requirements

| Requirement | Version / Notes                                  |
|-------------|--------------------------------------------------|
| PHP         | 8.2 or higher                                    |
| Composer    | 2.x                                              |
| MySQL       | 8.x (or MariaDB 10.4+)                            |
| Node.js     | _Not required_ — all front-end assets load via CDN |
| Extensions  | `pdo_mysql`, `mbstring`, `openssl`, `curl`, `bcmath`, `ctype`, `json` |

> **Note:** This package ships **without** the `vendor/` directory (standard practice).
> Running `composer install` downloads Laravel 12 and all dependencies declared in
> `composer.json`.

---

## 2. Step-by-Step Setup

### 2.1 Install PHP dependencies

```bash
cd invoice-budget-system
composer install
```

### 2.2 Create your environment file

```bash
cp .env.example .env
```

### 2.3 Generate the application key

```bash
php artisan key:generate
```

### 2.4 Configure the database

Create a MySQL database (default name expected is `invoice_budget`):

```sql
CREATE DATABASE invoice_budget CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then edit `.env` with your credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=invoice_budget
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### 2.5 Run migrations and seed demo data

```bash
php artisan migrate --seed
```

This creates all tables and populates:
- 2 users (admin + manager)
- 4 customers, 3 suppliers, 6 products
- 3 monthly budgets, each with 4 expenses
- 14 sales invoices and 10 purchase invoices spread over the last 150 days,
  with a realistic mix of paid / partial / pending / overdue statuses.

> To reset and re-seed at any time:
> ```bash
> php artisan migrate:fresh --seed
> ```

### 2.6 Create the storage symlink

```bash
php artisan storage:link
```

### 2.7 Start the development server

```bash
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser.

---

## 3. Demo Credentials

| Role    | Email                | Password   |
|---------|----------------------|------------|
| Admin   | admin@example.com    | password   |
| Manager | manager@example.com  | password   |

The login page pre-fills the admin credentials for convenience.

---

## 4. Configuration Reference

### Currency

```dotenv
APP_CURRENCY=INR
APP_CURRENCY_SYMBOL=₹
```

These back the `config('app.currency_symbol')` calls used throughout the views.
Change them to localize the displayed currency.

### Exchange Rate API

```dotenv
EXCHANGE_RATE_BASE=INR
EXCHANGE_RATE_URL=https://open.er-api.com/v6/latest
EXCHANGE_RATE_CACHE_TTL=3600
```

`open.er-api.com` requires no API key for the free tier. Results are cached for
`EXCHANGE_RATE_CACHE_TTL` seconds. If the network is unavailable the dashboard widget
fails gracefully and the rest of the app is unaffected.

### Sessions / Cache / Queue

The `.env.example` ships with `SESSION_DRIVER=database`, `CACHE_STORE=database`, and
`QUEUE_CONNECTION=database`. The required tables (`sessions`, `cache`, `jobs`) are created
by the framework migrations, so no extra setup is needed. You may switch these to `file`
or `redis` if preferred.

---

## 5. Running Tests

```bash
php artisan test
```

The test suite uses an in-memory SQLite database (configured in `phpunit.xml`), so it
runs without touching your MySQL data. It covers:

- **Unit** — `InvoiceCalculationServiceTest`: discount-then-tax line math, invoice
  aggregation, and zero-quantity edge cases.
- **Feature** — `AuthTest`: login screen renders, guests are redirected to login,
  valid admins reach the dashboard, and inactive users are rejected.

Run a single suite:

```bash
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
```

---

## 6. Troubleshooting

| Symptom                                   | Fix                                                                 |
|-------------------------------------------|---------------------------------------------------------------------|
| `No application encryption key`           | Run `php artisan key:generate`.                                     |
| `SQLSTATE[HY000] [1045]` access denied    | Check `DB_USERNAME` / `DB_PASSWORD` in `.env`.                      |
| `Unknown database 'invoice_budget'`       | Create the database (see 2.4) or change `DB_DATABASE`.              |
| Dashboard exchange widget empty           | Network/API unreachable — expected; the rest of the app still works.|
| Styles not loading                        | Bootstrap loads via CDN; confirm you have internet access.          |
| `419 Page Expired` on login              | Clear browser cookies / run `php artisan config:clear`.             |
| Permission errors on `storage/`           | `chmod -R 775 storage bootstrap/cache`.                            |

---

## 7. Production Notes

Before deploying to production:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Set `APP_ENV=production`, `APP_DEBUG=false`, and a strong `APP_KEY` in `.env`.
Point your web server's document root at the `public/` directory.
