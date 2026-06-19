@extends('layouts.app')
@section('title', 'Budgets')
@section('breadcrumbs')<li class="breadcrumb-item active">Budgets</li>@endsection

@section('content')
@php $cur = config('app.currency_symbol','₹'); @endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h6 class="mb-0">Budgets</h6>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search...">
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('budgets.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> New</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Period</th><th class="text-end">Budget</th><th class="text-end">Spent</th><th class="text-end">Remaining</th><th style="width:160px">Utilization</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($budgets as $budget)
                    @php
                        $spent = (float) ($budget->spent_total ?? 0);
                        $remaining = (float) $budget->budget_amount - $spent;
                        $util = (float) $budget->budget_amount > 0 ? min(100, round($spent / (float) $budget->budget_amount * 100, 1)) : 0;
                        $bar = $util >= 90 ? 'danger' : ($util >= 70 ? 'warning' : 'success');
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $budget->name }}</td>
                        <td>{{ $budget->period_label }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($budget->budget_amount, 2) }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($spent, 2) }}</td>
                        <td class="text-end {{ $remaining < 0 ? 'text-danger fw-semibold' : '' }}">{{ $cur }}{{ number_format($remaining, 2) }}</td>
                        <td>
                            <div class="progress" style="height:18px;">
                                <div class="progress-bar bg-{{ $bar }}" style="width: {{ $util }}%">{{ $util }}%</div>
                            </div>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('budgets.show', $budget) }}" class="btn btn-sm btn-light border" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('budgets.destroy', $budget) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this budget?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No budgets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $budgets->links() }}</div>
</div>
@endsection
