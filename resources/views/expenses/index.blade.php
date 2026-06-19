@extends('layouts.app')
@section('title', 'Expenses')
@section('breadcrumbs')<li class="breadcrumb-item active">Expenses</li>@endsection

@section('content')
@php $cur = config('app.currency_symbol','₹'); @endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h6 class="mb-0">Expenses</h6>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="budget_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All budgets</option>
                    @foreach ($budgets as $b)
                        <option value="{{ $b->id }}" @selected(request('budget_id') == $b->id)>{{ $b->name }} ({{ $b->period_label }})</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search...">
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> New</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Expense</th><th>Budget</th><th>Date</th><th class="text-end">Amount</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($expenses as $expense)
                    <tr>
                        <td class="fw-semibold">{{ $expense->name }}</td>
                        <td>{{ $expense->budget?->name ?? '—' }}</td>
                        <td>{{ $expense->expense_date?->format('d M Y') }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($expense->amount, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-light border" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this expense?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No expenses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $expenses->links() }}</div>
</div>
@endsection
