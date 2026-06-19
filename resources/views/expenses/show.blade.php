@extends('layouts.app')
@section('title', 'Expense Details')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('expenses.index') }}">Expenses</a></li>
<li class="breadcrumb-item active">{{ $expense->name }}</li>
@endsection

@section('content')
@php $cur = config('app.currency_symbol','₹'); @endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">{{ $expense->name }}</h6>
        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-3 text-muted">Budget</dt><dd class="col-9"><a href="{{ route('budgets.show', $expense->budget) }}">{{ $expense->budget?->name }}</a> ({{ $expense->budget?->period_label }})</dd>
            <dt class="col-3 text-muted">Date</dt><dd class="col-9">{{ $expense->expense_date?->format('d M Y') }}</dd>
            <dt class="col-3 text-muted">Amount</dt><dd class="col-9">{{ $cur }}{{ number_format($expense->amount, 2) }}</dd>
            <dt class="col-3 text-muted">Notes</dt><dd class="col-9">{{ $expense->notes ?: '—' }}</dd>
        </dl>
    </div>
</div>
@endsection
