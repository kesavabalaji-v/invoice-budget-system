<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Customer;
use App\Models\Supplier;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reports)
    {
    }

    public function index(): View
    {
        return view('reports.index');
    }

    public function sales(Request $request): View
    {
        $filters = $request->only(['from', 'to', 'customer_id', 'status']);

        return view('reports.sales', [
            'rows'      => $this->reports->salesReport($filters),
            'filters'   => $filters,
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function purchases(Request $request): View
    {
        $filters = $request->only(['from', 'to', 'supplier_id', 'status']);

        return view('reports.purchases', [
            'rows'      => $this->reports->purchaseReport($filters),
            'filters'   => $filters,
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function expenses(Request $request): View
    {
        $filters = $request->only(['from', 'to', 'budget_id']);

        return view('reports.expenses', [
            'rows'    => $this->reports->expenseReport($filters),
            'filters' => $filters,
            'budgets' => Budget::orderByDesc('year')->orderByDesc('month')->get(),
        ]);
    }

    public function budgetUtilization(Request $request): View
    {
        $filters = $request->only(['year', 'month']);

        return view('reports.budget_utilization', [
            'rows'    => $this->reports->budgetUtilizationReport($filters),
            'filters' => $filters,
        ]);
    }

    public function paymentStatus(Request $request): View
    {
        $filters = $request->only(['from', 'to', 'status']);

        return view('reports.payment_status', [
            'rows'    => $this->reports->paymentStatusReport($filters),
            'filters' => $filters,
        ]);
    }
}
