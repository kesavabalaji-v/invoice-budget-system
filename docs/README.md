# Invoice & Budget Management System

A complete, production-ready **Laravel 12** admin application for managing customers,
suppliers, products, purchase & sales invoices, payments, budgets, expenses, and
business reporting — with a live exchange-rate widget and a Chart.js dashboard.

Built strictly with MVC, Blade, Bootstrap 5, MySQL, Eloquent, Form Request validation,
Resource Controllers, a Service Layer, and the Repository Pattern.

---

## Table of Contents

1. [Features](#features)
2. [Tech Stack](#tech-stack)
3. [Screenshots](#screenshots)
4. [Architecture Overview](#architecture-overview)
5. [Folder Structure](#folder-structure)
6. [Reports](#reports)
7. [Exchange Rate API](#exchange-rate-api)
8. [Installation](#installation)
9. [Demo Credentials](#demo-credentials)
10. [Testing](#testing)
11. [License](#license)

---

## Features

### Authentication & Access Control
- Admin login / logout with session regeneration on sign-in and invalidation on sign-out.
- `admin` route middleware (`EnsureUserIsAuthenticated`) protects every business route.
- Inactive users (`is_active = false`) are blocked even with valid credentials.

### Dashboard
- KPI cards: Total Sales, Total Purchases, Total Expenses, Total Budget, Remaining Budget,
  Pending Payments, plus Paid / Overdue invoice counts.
- Four Chart.js charts: Monthly Sales, Monthly Purchases, Monthly Expenses, and
  Budget vs Expense (12-month rolling window).
- Live multi-currency exchange-rate widget (USD / EUR / GBP / INR).

### Master Data (full CRUD + search + pagination)
- **Customers** — name, company, email, phone, address, GST number, status.
- **Suppliers** — same shape as customers.
- **Products** — name, SKU (unique), description, price, tax %, status.

### Transactions
- **Sales Invoices** & **Purchase Invoices** with dynamic line items
  (product, qty, unit price, tax %, discount %, line total).
- Automatic Subtotal / Discount / Tax / Grand Total calculation — performed
  authoritatively on the server by a shared `InvoiceCalculationService`.
- Auto-generated invoice numbers (`SAL-YYYYMM-####` / `PUR-YYYYMM-####`).
- Create / Edit / Delete / View / **Print** (clean print-only layout) / Search / Pagination.

### Payments
- Record full or partial payments against any sales or purchase invoice.
- Polymorphic `payments` table serves both invoice types.
- Invoice status auto-syncs (`pending` → `partial` → `paid`, or `overdue` when past due).
- Deleting a payment recalculates the parent invoice status.

### Budgets & Expenses
- Monthly budgets (name, month, year, amount, notes) with computed
  **spent amount**, **remaining amount**, and **utilization %**.
- Expenses linked to a budget; budgets with expenses are protected from deletion.

### Reporting (5 reports, all filterable + printable)
Sales, Purchases, Expenses, Budget Utilization, and Payment Status — filter by
date range, customer/supplier, and status.

---

## Tech Stack

| Layer            | Technology                                   |
|------------------|----------------------------------------------|
| Framework        | Laravel 12 (PHP 8.2+)                         |
| Frontend         | Blade + Bootstrap 5 + Bootstrap Icons         |
| Charts           | Chart.js (CDN)                                |
| Database         | MySQL 8 (Eloquent ORM)                        |
| Auth             | Laravel session auth + custom middleware      |
| Patterns         | MVC, Service Layer, Repository Pattern        |
| External API     | open.er-api.com (exchange rates, cached)      |
| Testing          | PHPUnit 11 (Unit + Feature)                   |

---

## Screenshots

> _Placeholder — add screenshots after first run._

| Screen        | File                              |
|---------------|-----------------------------------|
| Login         | `docs/screenshots/login.png`      |
| Dashboard     | `docs/screenshots/dashboard.png`  |
| Sales Invoice | `docs/screenshots/sales-invoice.png` |
| Reports       | `docs/screenshots/reports.png`    |

---

## Architecture Overview

The application follows a layered architecture so that each concern lives in exactly
one place:

```
Request ─▶ Route ─▶ Middleware ─▶ Controller ─▶ Form Request (validation)
                                      │
                                      ▼
                                  Service Layer  ◀── Repository (data access)
                                      │
                                      ▼
                                  Eloquent Models ─▶ MySQL
                                      │
                                      ▼
                              Blade View (Bootstrap 5)
```

- **Controllers** stay thin — they validate (via Form Requests), delegate to services,
  and return views.
- **Services** hold business rules: `InvoiceCalculationService` (line/total math),
  `InvoiceNumberService` (sequential numbering), `PaymentService` (status engine),
  `ExchangeRateService` (cached API), `DashboardService` (metrics + chart data),
  and `ReportService` (the five reports).
- **Repositories** abstract data access for the master-data modules
  (`CustomerRepository`, `SupplierRepository`, `ProductRepository`) behind a
  `RepositoryInterface` / `BaseRepository`.

---

## Folder Structure

```
invoice-budget-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/         # Resource controllers + Auth + Dashboard + Reports
│   │   ├── Middleware/          # EnsureUserIsAuthenticated
│   │   └── Requests/            # Form Request validation classes
│   ├── Models/                  # Eloquent models + relationships + accessors/scopes
│   ├── Providers/               # App + Repository service providers
│   ├── Repositories/            # Repository pattern (Contracts + Base + concrete)
│   └── Services/                # Business-logic service layer
├── bootstrap/                   # Laravel 12 bootstrap (app.php, providers.php)
├── config/                      # Framework + custom currency / exchange-rate config
├── database/
│   ├── migrations/              # 9 domain tables + framework tables
│   └── seeders/                 # Users + rich demo data
├── docs/                        # README, INSTALLATION, ER diagram
├── public/                      # Web root (index.php, .htaccess)
├── resources/views/             # Blade: layouts, partials, one folder per module
├── routes/                      # web.php + console.php
├── storage/                     # Framework storage tree
└── tests/                       # Unit + Feature (PHPUnit)
```

---

## Reports

| #  | Report               | Filters                              | Notes                                            |
|----|----------------------|--------------------------------------|--------------------------------------------------|
| 1  | Sales Report         | Date range, customer, status         | Per-invoice rows + totals footer                 |
| 2  | Purchase Report      | Date range, supplier, status         | Per-invoice rows + totals footer                 |
| 3  | Expense Report       | Date range                           | Expenses grouped with budget context             |
| 4  | Budget Utilization   | Month / year                         | Computed spent / remaining / utilization %       |
| 5  | Payment Status       | Date range, status                   | Normalized sales + purchase rows with balance    |

Every report has a print button and a totals row.

---

## Exchange Rate API

`ExchangeRateService` fetches base-INR rates from **https://open.er-api.com/v6/latest**,
caches them (default TTL 3600s, configurable via `EXCHANGE_RATE_CACHE_TTL`), and exposes
`getDashboardRates()` for the dashboard widget. If the API is unreachable, the service
degrades gracefully and the dashboard still renders.

Relevant `.env` keys:

```
EXCHANGE_RATE_BASE=INR
EXCHANGE_RATE_URL=https://open.er-api.com/v6/latest
EXCHANGE_RATE_CACHE_TTL=3600
APP_CURRENCY=INR
APP_CURRENCY_SYMBOL=₹
```

---

## Installation

See **[INSTALLATION.md](INSTALLATION.md)** for the full step-by-step guide. Quick version:

```bash
composer install
cp .env.example .env
php artisan key:generate
# configure MySQL credentials in .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Then open http://127.0.0.1:8000.

---

## Demo Credentials

| Role    | Email                | Password   |
|---------|----------------------|------------|
| Admin   | admin@example.com    | password   |
| Manager | manager@example.com  | password   |

---

## Testing

```bash
php artisan test
```

Includes unit tests for the invoice calculation engine and feature tests for the
authentication flow. See INSTALLATION.md for details.

---

## License

Released for technical evaluation / educational use. Adapt freely.
