<?php

namespace App\Http\Controllers;

use App\Http\Requests\BudgetRequest;
use App\Models\Budget;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $budgets = Budget::withSum('expenses as spent_total', 'amount')
            ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->orderByDesc('year')->orderByDesc('month')
            ->paginate(10)
            ->withQueryString();

        return view('budgets.index', [
            'budgets' => $budgets,
            'q'       => $request->query('q'),
        ]);
    }

    public function create(): View
    {
        return view('budgets.create');
    }

    public function store(BudgetRequest $request): RedirectResponse
    {
        Budget::create($request->validated());

        return redirect()->route('budgets.index')
            ->with('success', 'Budget created successfully.');
    }

    public function show(Budget $budget): View
    {
        $budget->load(['expenses' => fn ($q) => $q->latest('expense_date')]);

        return view('budgets.show', compact('budget'));
    }

    public function edit(Budget $budget): View
    {
        return view('budgets.edit', compact('budget'));
    }

    public function update(BudgetRequest $request, Budget $budget): RedirectResponse
    {
        $budget->update($request->validated());

        return redirect()->route('budgets.index')
            ->with('success', 'Budget updated successfully.');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        if ($budget->expenses()->exists()) {
            return back()->with('error', 'Cannot delete a budget that has expenses linked to it.');
        }

        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Budget deleted successfully.');
    }
}
