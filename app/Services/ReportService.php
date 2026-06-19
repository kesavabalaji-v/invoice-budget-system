<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use Illuminate\Support\Collection;

/**
 * Builds filtered datasets for the Reporting module.
 * Each method accepts a filter array: from, to, customer_id, supplier_id, status.
 */
class ReportService
{
    public function salesReport(array $filters): Collection
    {
        return SalesInvoice::with('customer')
            ->between($filters['from'] ?? null, $filters['to'] ?? null)
            ->when($filters['customer_id'] ?? null, fn ($q, $id) => $q->where('customer_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest('invoice_date')
            ->get();
    }

    public function purchaseReport(array $filters): Collection
    {
        return PurchaseInvoice::with('supplier')
            ->between($filters['from'] ?? null, $filters['to'] ?? null)
            ->when($filters['supplier_id'] ?? null, fn ($q, $id) => $q->where('supplier_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest('invoice_date')
            ->get();
    }

    public function expenseReport(array $filters): Collection
    {
        return Expense::with('budget')
            ->between($filters['from'] ?? null, $filters['to'] ?? null)
            ->when($filters['budget_id'] ?? null, fn ($q, $id) => $q->where('budget_id', $id))
            ->latest('expense_date')
            ->get();
    }

    public function budgetUtilizationReport(array $filters): Collection
    {
        return Budget::withSum('expenses as spent_total', 'amount')
            ->when($filters['year'] ?? null, fn ($q, $y) => $q->where('year', $y))
            ->when($filters['month'] ?? null, fn ($q, $m) => $q->where('month', $m))
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get()
            ->map(function (Budget $b) {
                $spent = (float) ($b->spent_total ?? 0);
                $b->setAttribute('computed_spent', $spent);
                $b->setAttribute('computed_remaining', round((float) $b->budget_amount - $spent, 2));
                $b->setAttribute('computed_utilization',
                    (float) $b->budget_amount > 0 ? round($spent / (float) $b->budget_amount * 100, 2) : 0);

                return $b;
            });
    }

    public function paymentStatusReport(array $filters): Collection
    {
        $sales = SalesInvoice::with('customer')
            ->between($filters['from'] ?? null, $filters['to'] ?? null)
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->get()
            ->map(fn ($i) => $this->normalizeInvoiceRow($i, 'Sales', $i->customer?->name));

        $purchases = PurchaseInvoice::with('supplier')
            ->between($filters['from'] ?? null, $filters['to'] ?? null)
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->get()
            ->map(fn ($i) => $this->normalizeInvoiceRow($i, 'Purchase', $i->supplier?->name));

        return $sales->concat($purchases)->sortByDesc('invoice_date')->values();
    }

    protected function normalizeInvoiceRow($invoice, string $type, ?string $party): array
    {
        return [
            'type'           => $type,
            'invoice_number' => $invoice->invoice_number,
            'party'          => $party,
            'invoice_date'   => $invoice->invoice_date,
            'due_date'       => $invoice->due_date,
            'grand_total'    => (float) $invoice->grand_total,
            'paid_amount'    => (float) $invoice->paid_amount,
            'balance'        => (float) $invoice->balance_due,
            'status'         => $invoice->status,
        ];
    }
}
