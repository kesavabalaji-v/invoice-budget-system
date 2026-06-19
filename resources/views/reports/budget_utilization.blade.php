@extends('layouts.app')
@section('title', 'Budget Utilization Report')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
<li class="breadcrumb-item active">Budget Utilization</li>
@endsection

@section('content')
@php
    $cur = config('app.currency_symbol','₹');
    $months = [''=>'All', 1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];
@endphp
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small">Year</label><input type="number" name="year" value="{{ $filters['year'] ?? '' }}" class="form-control form-control-sm" placeholder="All"></div>
            <div class="col-md-3">
                <label class="form-label small">Month</label>
                <select name="month" class="form-select form-select-sm">
                    @foreach ($months as $v=>$l)<option value="{{ $v }}" @selected(($filters['month'] ?? '') == $v && $v !== '')>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('reports.budgetUtilization') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i></button>
            </div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Budget</th><th>Period</th><th class="text-end">Budget</th><th class="text-end">Spent</th><th class="text-end">Remaining</th><th style="width:180px">Utilization</th></tr></thead>
            <tbody>
                @forelse ($rows as $r)
                    @php $u = min(100, $r->computed_utilization); $bar = $r->computed_utilization >= 90 ? 'danger' : ($r->computed_utilization >= 70 ? 'warning' : 'success'); @endphp
                    <tr>
                        <td>{{ $r->name }}</td>
                        <td>{{ $r->period_label }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($r->budget_amount, 2) }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($r->computed_spent, 2) }}</td>
                        <td class="text-end {{ $r->computed_remaining < 0 ? 'text-danger fw-semibold' : '' }}">{{ $cur }}{{ number_format($r->computed_remaining, 2) }}</td>
                        <td><div class="progress" style="height:18px;"><div class="progress-bar bg-{{ $bar }}" style="width:{{ $u }}%">{{ number_format($r->computed_utilization, 1) }}%</div></div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No budgets for the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
