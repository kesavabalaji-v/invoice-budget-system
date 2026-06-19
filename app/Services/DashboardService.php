<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Aggregates all KPI figures and chart datasets for the dashboard.
 */
class DashboardService
{
    public function metrics(): array
    {
        $totalSales     = (float) SalesInvoice::sum('grand_total');
        $totalPurchases = (float) PurchaseInvoice::sum('grand_total');
        $totalExpenses  = (float) Expense::sum('amount');
        $totalBudget    = (float) Budget::sum('budget_amount');

        $salesPending = (float) SalesInvoice::whereIn('status', ['pending', 'partial', 'overdue'])
            ->sum(DB::raw('grand_total - paid_amount'));

        $purchasePending = (float) PurchaseInvoice::whereIn('status', ['pending', 'partial', 'overdue'])
            ->sum(DB::raw('grand_total - paid_amount'));

        return [
            'total_sales'       => $totalSales,
            'total_purchases'   => $totalPurchases,
            'total_expenses'    => $totalExpenses,
            'total_budget'      => $totalBudget,
            'remaining_budget'  => round($totalBudget - $totalExpenses, 2),
            'pending_payments'  => round($salesPending + $purchasePending, 2),
            'overdue_invoices'  => SalesInvoice::where('status', 'overdue')->count()
                                    + PurchaseInvoice::where('status', 'overdue')->count(),
            'paid_invoices'     => SalesInvoice::where('status', 'paid')->count()
                                    + PurchaseInvoice::where('status', 'paid')->count(),
        ];
    }

    /**
     * Monthly totals for the current year, indexed Jan..Dec, for Chart.js.
     */
    public function charts(?int $year = null): array
    {
        $year ??= (int) now()->year;

        return [
            'labels'    => $this->monthLabels(),
            'sales'     => $this->monthlyTotals(SalesInvoice::class, 'grand_total', $year),
            'purchases' => $this->monthlyTotals(PurchaseInvoice::class, 'grand_total', $year),
            'expenses'  => $this->monthlyExpenseTotals($year),
            'budget_vs_expense' => $this->budgetVsExpense($year),
        ];
    }

    protected function monthLabels(): array
    {
        return ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    }

    protected function monthlyTotals(string $modelClass, string $column, int $year): array
    {
        $rows = $modelClass::query()
            ->whereYear('invoice_date', $year)
            ->select(DB::raw('MONTH(invoice_date) as m'), DB::raw("SUM({$column}) as total"))
            ->groupBy('m')
            ->pluck('total', 'm');

        return $this->fillMonths($rows);
    }

    protected function monthlyExpenseTotals(int $year): array
    {
        $rows = Expense::query()
            ->whereYear('expense_date', $year)
            ->select(DB::raw('MONTH(expense_date) as m'), DB::raw('SUM(amount) as total'))
            ->groupBy('m')
            ->pluck('total', 'm');

        return $this->fillMonths($rows);
    }

    protected function budgetVsExpense(int $year): array
    {
        $budgets = Budget::query()
            ->where('year', $year)
            ->select('month', DB::raw('SUM(budget_amount) as total'))
            ->groupBy('month')
            ->pluck('total', 'month');

        $expenses = Expense::query()
            ->whereYear('expense_date', $year)
            ->select(DB::raw('MONTH(expense_date) as m'), DB::raw('SUM(amount) as total'))
            ->groupBy('m')
            ->pluck('total', 'm');

        return [
            'budget'  => $this->fillMonths($budgets),
            'expense' => $this->fillMonths($expenses),
        ];
    }

    /** Convert a [month => total] collection into a 12-element array. */
    protected function fillMonths($rows): array
    {
        $out = [];
        for ($m = 1; $m <= 12; $m++) {
            $out[] = round((float) ($rows[$m] ?? 0), 2);
        }

        return $out;
    }
}
