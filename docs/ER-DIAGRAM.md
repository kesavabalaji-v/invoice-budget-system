# Database Design — ER Diagram & Relationships

## Overview

The schema has **9 domain tables** plus Laravel's framework tables
(`users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`). All monetary columns use
`DECIMAL` for exact arithmetic, and soft deletes are applied where historical records
must be preserved (customers, suppliers, products, invoices, payments).

## Entity Relationship Diagram (textual)

```
┌─────────────┐
│   users     │  (auth; role: admin/manager/staff, is_active)
└─────────────┘

┌─────────────┐         ┌──────────────────────┐         ┌────────────────────────────┐
│  customers  │ 1     n │   sales_invoices     │ 1     n │   sales_invoice_items      │
│             │────────▶│                      │────────▶│                            │
│ name        │         │ invoice_number (UQ)  │         │ sales_invoice_id (FK)      │
│ company     │         │ customer_id (FK)     │         │ product_id (FK)            │
│ email       │         │ invoice_date         │         │ quantity                   │
│ gst_number  │         │ due_date             │         │ unit_price                 │
│ status      │         │ subtotal             │         │ tax_percentage             │
└─────────────┘         │ tax_amount           │         │ discount_percentage        │
                        │ discount_amount      │         │ line_total                 │
                        │ grand_total          │         └────────────────────────────┘
                        │ paid_amount          │
                        │ status               │
                        └──────────┬───────────┘
                                   │ 1
                                   │
                                   │ n  (polymorphic: payable_type/payable_id)
                          ┌────────▼─────────┐
                          │    payments      │
                          │ payable_type     │◀───────────────┐
                          │ payable_id       │                │ n
                          │ amount           │                │
                          │ payment_date     │                │ 1
                          │ payment_method   │     ┌──────────┴───────────┐
                          │ reference_number │     │  purchase_invoices   │
                          └──────────────────┘     │ invoice_number (UQ)  │
                                   ▲ n              │ supplier_id (FK)     │
                                   │                │ invoice_date         │
                                   │ 1              │ due_date             │
                        ┌──────────┴───────────┐    │ subtotal / tax /     │
                        │  purchase_invoices   │    │ discount / grand /   │
                        └──────────┬───────────┘    │ paid_amount / status │
                                   │ 1              └──────────────────────┘
                                   │
                                   │ n
                        ┌──────────▼─────────────────┐
                        │  purchase_invoice_items    │
                        │ purchase_invoice_id (FK)   │
                        │ product_id (FK)            │
                        │ quantity / unit_price /    │
                        │ tax_% / discount_% /       │
                        │ line_total                 │
                        └────────────────────────────┘

┌─────────────┐ 1     n ┌──────────────────────────────┐
│  suppliers  │────────▶│  purchase_invoices (above)   │
└─────────────┘         └──────────────────────────────┘

┌─────────────┐ 1     n ┌──────────────────────────────┐
│  products   │────────▶│  *_invoice_items (both)      │
└─────────────┘         └──────────────────────────────┘

┌─────────────┐ 1     n ┌──────────────────────────────┐
│  budgets    │────────▶│   expenses                   │
│ name        │         │ budget_id (FK, RESTRICT)     │
│ month/year  │         │ name / expense_date / amount │
│ budget_amt  │         └──────────────────────────────┘
└─────────────┘
```

## Relationships Summary

| Parent           | Child                    | Type         | On Delete   |
|------------------|--------------------------|--------------|-------------|
| customers        | sales_invoices           | 1‑to‑many    | cascade FK  |
| suppliers        | purchase_invoices        | 1‑to‑many    | cascade FK  |
| sales_invoices   | sales_invoice_items      | 1‑to‑many    | cascade     |
| purchase_invoices| purchase_invoice_items   | 1‑to‑many    | cascade     |
| products         | sales_invoice_items      | 1‑to‑many    | restrict    |
| products         | purchase_invoice_items   | 1‑to‑many    | restrict    |
| sales_invoices   | payments                 | 1‑to‑many *(polymorphic)* | cascade |
| purchase_invoices| payments                 | 1‑to‑many *(polymorphic)* | cascade |
| budgets          | expenses                 | 1‑to‑many    | restrict    |

## Key Design Decisions

- **Polymorphic payments** — a single `payments` table (`payable_type`, `payable_id`)
  serves both sales and purchase invoices, avoiding two near-identical payment tables.
- **Stored monetary aggregates** — `subtotal`, `tax_amount`, `discount_amount`,
  `grand_total`, and `paid_amount` are persisted on each invoice for fast querying;
  they are recomputed authoritatively by `InvoiceCalculationService` / `PaymentService`
  on every write, so they never drift.
- **DECIMAL precision** — line values use `DECIMAL(12,2)`; invoice/budget totals use
  `DECIMAL(14,2)` to accommodate large aggregates.
- **Indexes** — foreign keys, `status` columns, and searchable text columns
  (name, email, invoice_number, sku) are indexed.
- **Soft deletes** — on customers, suppliers, products, both invoice types, and payments,
  so historical financial records are retained.
- **Unique constraints** — `products.sku`, both `invoice_number` columns, and a composite
  `unique(name, month, year)` on `budgets`.
```
