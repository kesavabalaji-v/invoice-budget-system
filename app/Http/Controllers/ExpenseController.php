<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $expenses = Expense::with('budget')
            ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->when($request->query('budget_id'), fn ($q, $id) => $q->where('budget_id', $id))
            ->latest('expense_date')
            ->paginate(10)
            ->withQueryString();

        return view('expenses.index', [
            'expenses' => $expenses,
            'budgets'  => Budget::orderByDesc('year')->orderByDesc('month')->get(),
            'q'        => $request->query('q'),
        ]);
    }

    public function create(): View
    {
        return view('expenses.create', [
            'budgets' => Budget::orderByDesc('year')->orderByDesc('month')->get(),
        ]);
    }

    public function store(ExpenseRequest $request): RedirectResponse
    {
        Expense::create($request->validated());

        return redirect()->route('expenses.index')
            ->with('success', 'Expense recorded and deducted from the budget.');
    }

    public function show(Expense $expense): View
    {
        $expense->load('budget');

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.edit', [
            'expense' => $expense,
            'budgets' => Budget::orderByDesc('year')->orderByDesc('month')->get(),
        ]);
    }

    public function update(ExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $expense->update($request->validated());

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }
}
