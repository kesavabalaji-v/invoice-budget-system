# User Guide: Invoice & Budget Management System

A hands-on walkthrough of every major feature. This guide assumes you've completed
**INSTALLATION.md** and the app is running at http://127.0.0.1:8000.

---

## Table of Contents

1. [Logging In](#logging-in)
2. [Understanding the Dashboard](#understanding-the-dashboard)
3. [Managing Master Data](#managing-master-data)
   - [Customers](#customers)
   - [Suppliers](#suppliers)
   - [Products](#products)
4. [Creating & Managing Sales Invoices](#creating--managing-sales-invoices)
5. [Creating & Managing Purchase Invoices](#creating--managing-purchase-invoices)
6. [Recording Payments](#recording-payments)
7. [Managing Budgets & Expenses](#managing-budgets--expenses)
8. [Running Reports](#running-reports)
9. [Common Tasks](#common-tasks)
10. [Troubleshooting](#troubleshooting)

---

## Logging In

1. Navigate to **http://127.0.0.1:8000** — the login page appears.
2. The admin email (`admin@example.com`) and password (`password`) are pre-filled.
3. Click **Login**.
4. You land on the **Dashboard**.

> **Note:** Only users with `is_active = true` can log in. Inactive users are rejected
> even with correct credentials.

---

## Understanding the Dashboard

The dashboard is your control center. It displays:

### KPI Cards (top row)
- **Total Sales** — sum of all sales invoice grand totals.
- **Total Purchases** — sum of all purchase invoice grand totals.
- **Total Expenses** — sum of all expenses.
- **Total Budget** — sum of all budget amounts.
- **Remaining Budget** — total budget minus total expenses.
- **Pending Payments** — count of invoices awaiting payment.

### Invoice Summary Cards
- **Paid Invoices** — count of fully paid sales + purchase invoices.
- **Overdue Invoices** — count of invoices past their due date and unpaid.

### Exchange Rate Widget
Shows live multi-currency rates (USD, EUR, GBP to INR, cached for 1 hour).
If the API is unreachable, the widget displays "N/A" — this is safe; the rest of the app
continues to work.

### Charts (Chart.js)
1. **Monthly Sales** (12-month bar chart) — sales invoices by creation month.
2. **Monthly Purchases** (12-month bar chart) — purchase invoices by creation month.
3. **Monthly Expenses** (12-month bar chart) — expenses by creation month.
4. **Budget vs Expense** (12-month line chart) — budgeted vs spent per month.

---

## Managing Master Data

Master data (customers, suppliers, products) is found in the **Master Data** sidebar menu.

### Customers

**Purpose:** Store buyer information for sales invoices.

#### Add a Customer
1. Click **Master Data** → **Customers**.
2. Click **Add Customer** (button, top-right).
3. Fill in:
   - **Name** (required)
   - **Company Name** (optional)
   - **Email** (optional, but good practice)
   - **Phone** (optional)
   - **Address** (optional)
   - **GST Number** (optional, for Indian GST tracking)
   - **Status** (Active / Inactive)
4. Click **Save**.

#### Search Customers
On the Customers index page, type in the search box (top-left). It filters by name,
company, or email as you type.

#### Edit a Customer
1. Click the customer's name (or row).
2. Click **Edit** (button).
3. Make changes and click **Save**.

#### View a Customer's History
Click the customer's name to see their profile and all associated sales invoices.

#### Delete a Customer
1. Click the customer's row.
2. Click **Delete** (button).
3. Confirm.

> **Note:** Deletion is "soft" — the customer is hidden from the UI but remains in the
> database for historical reporting.

### Suppliers

**Purpose:** Store vendor information for purchase invoices.

Suppliers work identically to customers, except they're used on purchase invoices.

**Add / Edit / Search / View / Delete** follow the same steps as Customers.

### Products

**Purpose:** Line-item building blocks for invoices.

#### Add a Product
1. Click **Master Data** → **Products**.
2. Click **Add Product**.
3. Fill in:
   - **Name** (required)
   - **SKU** (required, must be unique)
   - **Description** (optional)
   - **Price** (decimal, e.g., 1500.50)
   - **Tax Percentage** (decimal, e.g., 18 for 18% GST)
   - **Status** (Active / Inactive)
4. Click **Save**.

#### Search Products
Filter by name or SKU on the Products index page.

#### Edit a Product
Click the product, then click **Edit**.

> **Warning:** Editing an existing product's price or tax % affects *future* invoices
> only; it does not recalculate historical invoices.

#### Delete a Product
Click the product, then click **Delete**.

> **Note:** You cannot delete a product that is currently linked to invoice line items
> (foreign key constraint). If needed, set its status to **Inactive** instead.

---

## Creating & Managing Sales Invoices

Sales invoices are bills you send to customers (you are the seller).

### Create a Sales Invoice

1. Click **Transactions** → **Sales Invoices**.
2. Click **New Sales Invoice** (button).
3. **Select Customer** — click the dropdown and pick a customer.
   > If no customers exist, go to Master Data → Customers and add one first.
4. **Fill Dates**:
   - **Invoice Date** (today by default)
   - **Due Date** (when payment is due)
5. **Add Line Items**:
   - Click **Add Item** (button under the empty line-items table).
   - A new row appears.
   - **Product**: Click the dropdown and select a product.
   - **Quantity**: Enter how many units (e.g., 2).
   - **Unit Price**: Auto-filled from the product, but you can override (e.g., apply a
     negotiated rate).
   - **Tax %**: Auto-filled from the product, but you can override.
   - **Discount %**: Optional; a per-line discount (e.g., 10 for 10% off).
   - Line total calculates automatically: 
     ```
     gross = qty × unit_price
     discounted = gross × (1 - discount% / 100)
     tax = discounted × tax% / 100
     line_total = discounted + tax
     ```
   - Click **Add Item** again to add more lines, or **Remove** to delete one.
6. **Review Totals** (auto-calculated at the bottom):
   - **Subtotal** = sum of gross amounts (before discount & tax)
   - **Discount** = sum of per-line discounts
   - **Tax** = sum of per-line taxes
   - **Grand Total** = subtotal − discount + tax
7. **Add Notes** (optional, e.g., "Payment terms: Net 30").
8. Click **Save**.

> The invoice is created with status **Pending** (unpaid).

### View a Sales Invoice

1. Click **Transactions** → **Sales Invoices**.
2. Click the invoice number (e.g., `SAL-202406-0001`).
3. See the full details: line items, totals, and payment history.

### Edit a Sales Invoice

1. On the view page, click **Edit** (button).
2. Modify line items, dates, or notes.
3. Click **Save**.

> **Note:** The system recalculates all line totals and grand total when you save;
> you cannot "freeze" a total.

### Print a Sales Invoice

1. On the view page, click **Print** (button).
2. A print-friendly layout opens in a new tab (no sidebar, no buttons).
3. Press **Ctrl+P** (or **Cmd+P**) to print to PDF or paper.

### Delete a Sales Invoice

1. On the view page, click **Delete** (button).
2. Confirm.

> Deleting an invoice is soft-deletion; it remains in the database but is hidden from
> normal views. Its line items are also soft-deleted.

### Record a Payment

See [Recording Payments](#recording-payments) below.

---

## Creating & Managing Purchase Invoices

Purchase invoices are bills you receive from suppliers (you are the buyer).

The workflow is identical to Sales Invoices, except:
- You select a **Supplier** instead of a Customer.
- Invoice numbers are prefixed `PUR-` (e.g., `PUR-202406-0001`).
- They appear under **Transactions** → **Purchase Invoices**.
- Status, dates, line items, and payments work the same way.

### Quick Walkthrough

1. Click **Transactions** → **Purchase Invoices**.
2. Click **New Purchase Invoice**.
3. Select a supplier (or add one under Master Data → Suppliers first).
4. Set invoice date and due date.
5. Add line items: product, quantity, unit price, tax %, discount %.
6. Review totals (auto-calculated).
7. Add notes if needed.
8. Click **Save**.
9. To record a payment, see [Recording Payments](#recording-payments) below.

---

## Recording Payments

Payments are recorded against invoices (both sales and purchase) to track how much
has been paid and what's outstanding.

### Record a Payment

#### Via Invoice View Page
1. Open a **Sales Invoice** or **Purchase Invoice** (view page).
2. Scroll down to **Record Payment** section.
3. Enter:
   - **Amount** (decimal; defaults to the invoice's balance due, but you can enter any
     amount to record partial payments).
   - **Payment Method** (Cash / Bank Transfer / Cheque / UPI / Card / Other).
   - **Reference Number** (e.g., cheque number, transaction ID, optional).
   - **Notes** (optional, e.g., "Partial advance").
   - **Payment Date** (defaults to today).
4. Click **Record Payment**.
5. The invoice's **Paid Amount** increases and **Status** updates automatically:
   - If fully paid: **Paid** ✓
   - If partially paid: **Partial** ⊕
   - If overdue and unpaid: **Overdue** ✗

#### Via Payments Index
1. Click **Finance** → **Payments**.
2. View all payments across both invoice types in one list.
3. Filter by payment method.
4. See the polymorphic invoice link (click to view the parent invoice).

### View Payment Details
On the invoice view page, scroll to **Payment History** to see all payments
recorded against that invoice, with amounts, dates, and methods.

### Delete a Payment
1. On the invoice view page, find the payment in the **Payment History** table.
2. Click **Delete** (trash icon).
3. Confirm.
4. The invoice's **Paid Amount** and **Status** recalculate immediately.

### Understand Invoice Status
- **Pending** — created, zero payments, due date not yet passed.
- **Partial** — received some payment, but balance due > 0.
- **Paid** — paid amount >= grand total.
- **Overdue** — due date is in the past, and balance due > 0 (status auto-updates daily).

---

## Managing Budgets & Expenses

Budgets let you plan monthly spending. Expenses track actual outlays against those budgets.

### Create a Budget

1. Click **Finance** → **Budgets**.
2. Click **New Budget**.
3. Fill in:
   - **Name** (e.g., "Q2 Operations").
   - **Month** (1–12).
   - **Year** (e.g., 2026).
   - **Budget Amount** (decimal, the planned spend).
   - **Notes** (optional).
4. Click **Save**.

> A budget is unique by (name, month, year). You cannot create two budgets named
> "Operations" for the same month/year.

### View Budget Utilization
1. On the Budgets index page, each row shows:
   - **Budget Name**
   - **Month/Year**
   - **Budgeted Amount**
   - **Spent Amount** (sum of linked expenses)
   - **Remaining Amount** (budgeted − spent)
   - **Utilization %** (spent / budgeted × 100%, as a progress bar)
2. Click the budget name to see full details and all linked expenses.

### Record an Expense
1. Click **Finance** → **Expenses**.
2. Click **New Expense**.
3. Fill in:
   - **Budget** (required; dropdown of all budgets).
   - **Name** (e.g., "Office Rent").
   - **Expense Date** (when the expense occurred).
   - **Amount** (decimal).
   - **Notes** (optional).
4. Click **Save**.

### Edit/Delete an Expense
1. On the Expenses index, click the expense name.
2. Click **Edit** to modify, or **Delete** to remove.

> If you delete an expense, the parent budget's **Spent Amount** and **Remaining Amount**
> recalculate immediately.

### Delete a Budget
1. On the Budgets index, click the budget name.
2. Click **Delete** (if no expenses are linked).

> You **cannot** delete a budget that has expenses attached. Delete the expenses first,
> or set the budget's notes to indicate it's archived.

### Budget Summary
The Dashboard's **Budget vs Expense** chart shows your 12-month budgeted vs actual spend
at a glance.

---

## Running Reports

Reports aggregate data across invoices, payments, expenses, and budgets. All reports are
filterable and printable.

### Access Reports
Click **Insights** → **Reports** in the sidebar.

### Report Types

#### 1. Sales Report
Shows all sales invoices, filterable by:
- **Date Range** (invoice date from/to)
- **Customer**
- **Status** (Pending / Partial / Paid / Overdue)

**Columns:**
- Invoice Number
- Customer Name
- Invoice Date
- Due Date
- Grand Total
- Paid Amount
- Balance Due
- Status

**Footer:** Total Sales (sum of Grand Total), Total Paid, Total Balance Due.

#### 2. Purchase Report
Identical to Sales Report, but for purchase invoices (supplier instead of customer).

**Columns:**
- Invoice Number
- Supplier Name
- Invoice Date
- Due Date
- Grand Total
- Paid Amount
- Balance Due
- Status

#### 3. Expense Report
Shows all expenses, filterable by:
- **Date Range** (expense date from/to)

**Columns:**
- Expense Name
- Budget Name
- Expense Date
- Amount

**Footer:** Total Expenses.

#### 4. Budget Utilization Report
Shows all budgets with computed utilization, filterable by:
- **Month / Year**

**Columns:**
- Budget Name
- Budgeted Amount
- Spent Amount
- Remaining Amount
- Utilization %

**Footer:** Total Budgeted, Total Spent, Total Remaining.

#### 5. Payment Status Report
Consolidated view of all payments across both invoice types, filterable by:
- **Date Range** (payment date from/to)
- **Status** (Pending / Partial / Paid / Overdue)

**Columns:**
- Type (Sales / Purchase)
- Invoice Number
- Party (Customer / Supplier Name)
- Invoice Date
- Due Date
- Grand Total
- Paid Amount
- Balance Due
- Status

**Footer:** Totals across all rows.

### How to Use a Report

1. Navigate to **Insights** → **Reports** and click on the report you want.
2. (Optional) Set filters using the form at the top (date range, dropdown selections).
3. Click **Filter** or **Apply** (or press Enter).
4. Results appear below as a table with a totals footer.
5. To **print**, click the **Print** button (top-right) — opens a print-friendly layout.
6. Press **Ctrl+P** / **Cmd+P** to save as PDF or print to paper.
7. To **reset filters**, click **Reset** or clear the form fields and re-apply.

### Export Data
> Currently, reports are viewed in-browser. To export to Excel:
> - Select all rows (Ctrl+A in the table)
> - Copy (Ctrl+C)
> - Paste into a spreadsheet application (Excel, Google Sheets, LibreOffice).
> 
> A future enhancement could add CSV export buttons.

---

## Common Tasks

### Task: Send an Invoice to a Customer

1. **Create the invoice** → Transactions → Sales Invoices → New → select customer, add
   line items, save.
2. **Print a PDF** → view the invoice, click Print, use browser Print (Ctrl+P) to save
   as PDF.
3. **Email the PDF** — save the PDF to your computer and email it using your email client
   (the app does not have email-sending yet).

### Task: Track Partial Payments

1. **Record the first payment** → open the invoice, enter partial amount, click Record
   Payment.
2. Invoice status becomes **Partial** ⊕.
3. **Record more payments** → repeat step 1 as payments arrive.
4. **Last payment** → when total paid equals grand total, status changes to **Paid** ✓.
5. **View payment history** — scroll down on the invoice to see all payments.

### Task: Compare Budget vs Actual Spend

1. **Create a budget** → Finance → Budgets → New → set name, month, year, amount.
2. **Record expenses** → Finance → Expenses → New → assign to that budget.
3. **Check utilization** → Budgets index shows % spent in a progress bar.
4. **Deep dive** → click the budget name to see all linked expenses and remaining balance.

### Task: Generate a Year-End Sales Summary

1. **Go to Sales Report** → Insights → Reports → Sales Report.
2. **Set date range** → January 1, 2026 to December 31, 2026.
3. **Click Filter** → see all sales invoices for the year.
4. **Print the report** → click Print, then Ctrl+P, save as PDF.
5. **Footer shows totals** — Total Sales, Total Paid, Total Balance Due for the year.

### Task: Find Overdue Invoices

1. **Dashboard** → KPI card shows **Overdue Invoices** count.
2. **Deep dive** → Transactions → Sales Invoices → filter by status **Overdue**.
3. **Or use a report** → Insights → Reports → Payment Status → filter by Status **Overdue**.
4. **Take action** → click an overdue invoice, add a note, maybe record a late payment.

### Task: Audit Transactions

1. **Sales Invoice History** → Transactions → Sales Invoices → view any invoice.
2. **Soft deletes are preserved** — use the database to query deleted invoices if needed.
3. **No automatic audit log yet** — a future enhancement.

---

## Troubleshooting

### I can't log in

**Symptom:** Login page rejects my email/password.

**Solution:**
- Confirm email is correct (case-insensitive): `admin@example.com` or `manager@example.com`.
- Password is `password` (case-sensitive).
- If you've changed the password, you'll need database access to reset it manually:
  ```sql
  UPDATE users SET password = BCRYPT('newpassword') WHERE email = 'admin@example.com';
  ```
  (Or use Laravel Tinker: `php artisan tinker` → `User::find(1)->update(['password' => bcrypt('newpassword')])`)

### An invoice total is wrong

**Symptom:** Line items don't sum to the grand total shown.

**Cause:** The calculation logic applies discount *before* tax on each line:
```
gross = qty × unit_price
discounted = gross × (1 − discount%)
tax = discounted × tax%
line_total = discounted + tax
```

**Example:**
- Qty: 1, Unit Price: 100, Discount 10%, Tax 18%
- Gross: 100
- Discounted: 100 − 10 = 90
- Tax: 90 × 0.18 = 16.20
- Line Total: 90 + 16.20 = 106.20

### A payment didn't record

**Symptom:** I clicked "Record Payment" but the invoice still shows "Pending."

**Cause:**
- The page didn't save. Try clicking **Record Payment** again.
- If the amount was 0 or blank, it may have been rejected. Re-enter a valid amount.

**Solution:**
- Refresh the page (F5) to see the latest state.
- If the payment is still missing, check the **Payment History** section below.

### Budget utilization doesn't match

**Symptom:** The budget's **Spent Amount** is different from what I expect.

**Cause:** Expenses are summed from all records linked to that budget.

**Solution:**
- Click the budget name and scroll to **Linked Expenses** to see the full list.
- If an expense is missing, it may be linked to a different budget.
- If an expense should be deleted, delete it; the budget totals recalculate.

### The Exchange Rate widget shows "N/A"

**Symptom:** Dashboard widget doesn't display currency rates.

**Cause:** The external API (open.er-api.com) is unreachable.

**Solution:**
- This is **not** a critical error. The rest of the app works fine.
- Check your internet connection.
- The API may be temporarily down. Check back in a few minutes.
- The system caches rates for 1 hour, so if rates were fetched earlier, the cached
  values are used.

### I can't delete a product

**Symptom:** "Delete" button is disabled or fails silently.

**Cause:** The product is linked to line items on existing invoices.

**Solution:**
- Set the product's status to **Inactive** instead of deleting it.
- Or, if you must delete it, soft-delete all invoices using that product first
  (or manually in the database).

### What happens when I soft-delete something?

**Symptom:** I deleted an invoice, but it still appears in reports.

**Cause:** Soft deletes hide records from the UI but keep them in the database.

**Why:** Financial records must be retained for audits and historical reporting.

**Solution:**
- Soft-deleted records are hidden in the normal UI.
- To permanently remove them (if you really need to), run:
  ```bash
  php artisan tinker
  > SalesInvoice::onlyTrashed()->forceDelete();
  ```
  ⚠️ **Warning:** This is permanent and should be done only with legal/audit approval.

### The print layout doesn't look right

**Symptom:** Print preview is missing styling or looks broken.

**Cause:** Browser print settings may be stripping CSS.

**Solution:**
- In the print dialog, enable **Background graphics** (or similar option).
- Try printing to PDF instead of paper.
- Use **Print to file** (PDF) as a more reliable fallback.

### I accidentally deleted something important

**Symptom:** An invoice / expense / budget is gone.

**Cause:** Soft delete hid it, or you hard-deleted it.

**Recovery:**
- For soft deletes, query the database:
  ```bash
  php artisan tinker
  > SalesInvoice::onlyTrashed()->get();
  ```
- Contact a database admin to restore if hard-deleted.

---

## Next Steps

- **Explore the Dashboard** — familiarize yourself with the KPIs and charts.
- **Add a few test customers and products** — see how they populate invoice dropdowns.
- **Create a sample invoice** — walk through the line-item editor and understand the math.
- **Record a payment** — watch the status change from Pending → Partial → Paid.
- **Build a budget and log expenses** — see utilization change in real time.
- **Run a report** — experiment with filters and print layouts.

That's it! The system is designed to be self-explanatory. Happy invoicing.
