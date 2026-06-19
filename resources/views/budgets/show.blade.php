@extends('layouts.app')
@section('title', 'Budget Details')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('budgets.index') }}">Budgets</a></li>
<li class="breadcrumb-item active">{{ $budget->name }}</li>
@endsection

@section('content')
@php
    $cur = config('app.currency_symbol','₹');
    $util = min(100, $budget->utilization_percentage);
    $bar = $budget->utilization_percentage >= 90 ? 'danger' : ($budget->utilization_percentage >= 70 ? 'warning' : 'success');
@endphp
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $budget->name }}</h6>
                <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
            </div>
            <div class="card-body">
                <p class="text-muted mb-1">{{ $budget->period_label }}</p>
                <h3 class="mb-3">{{ $cur }}{{ number_format($budget->budget_amount, 2) }}</h3>
                <div class="progress mb-2" style="height:22px;">
                    <div class="progress-bar bg-{{ $bar }}" style="width: {{ $util }}%">{{ number_format($budget->utilization_percentage, 1) }}%</div>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Spent: {{ $cur }}{{ number_format($budget->spent_amount, 2) }}</span>
                    <span class="{{ $budget->remaining_amount < 0 ? 'text-danger fw-semibold' : 'text-success' }}">Remaining: {{ $cur }}{{ number_format($budget->remaining_amount, 2) }}</span>
                </div>
                @if ($budget->notes)<hr><p class="mb-0 small text-muted">{{ $budget->notes }}</p>@endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Expenses</h6>
                <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Add Expense</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Expense</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse ($budget->expenses as $expense)
                            <tr>
                                <td>{{ $expense->name }}</td>
                                <td>{{ $expense->expense_date?->format('d M Y') }}</td>
                                <td class="text-end">{{ $cur }}{{ number_format($expense->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No expenses recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
