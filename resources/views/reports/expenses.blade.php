@extends('layouts.app')
@section('title', 'Expense Report')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
<li class="breadcrumb-item active">Expenses</li>
@endsection

@section('content')
@php $cur = config('app.currency_symbol','₹'); $total = $rows->sum('amount'); @endphp
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small">From</label><input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-3"><label class="form-label small">To</label><input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small">Budget</label>
                <select name="budget_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach ($budgets as $b)<option value="{{ $b->id }}" @selected(($filters['budget_id'] ?? null) == $b->id)>{{ $b->name }} ({{ $b->period_label }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('reports.expenses') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i></button>
            </div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Expense</th><th>Budget</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @forelse ($rows as $r)
                    <tr><td>{{ $r->name }}</td><td>{{ $r->budget?->name }}</td><td>{{ $r->expense_date?->format('d M Y') }}</td><td class="text-end">{{ $cur }}{{ number_format($r->amount, 2) }}</td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No records for the selected filters.</td></tr>
                @endforelse
            </tbody>
            @if ($rows->isNotEmpty())
            <tfoot class="table-light fw-bold"><tr><td colspan="3" class="text-end">Total</td><td class="text-end">{{ $cur }}{{ number_format($total, 2) }}</td></tr></tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
