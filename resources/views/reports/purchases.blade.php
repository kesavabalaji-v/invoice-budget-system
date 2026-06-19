@extends('layouts.app')
@section('title', 'Purchase Report')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
<li class="breadcrumb-item active">Purchases</li>
@endsection

@section('content')
@php
    $cur = config('app.currency_symbol','₹');
    $total = $rows->sum('grand_total');
    $paid = $rows->sum('paid_amount');
@endphp
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2"><label class="form-label small">From</label><input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><label class="form-label small">To</label><input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small">Supplier</label>
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach ($suppliers as $c)<option value="{{ $c->id }}" @selected(($filters['supplier_id'] ?? null) == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach (['pending','partial','paid','overdue'] as $s)<option value="{{ $s }}" @selected(($filters['status'] ?? null) === $s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('reports.purchases') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Invoice #</th><th>Supplier</th><th>Date</th><th>Status</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Balance</th></tr></thead>
            <tbody>
                @forelse ($rows as $r)
                    <tr>
                        <td>{{ $r->invoice_number }}</td>
                        <td>{{ $r->supplier?->name }}</td>
                        <td>{{ $r->invoice_date?->format('d M Y') }}</td>
                        <td><span class="badge bg-secondary text-capitalize">{{ $r->status }}</span></td>
                        <td class="text-end">{{ $cur }}{{ number_format($r->grand_total, 2) }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($r->paid_amount, 2) }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($r->balance_due, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No records for the selected filters.</td></tr>
                @endforelse
            </tbody>
            @if ($rows->isNotEmpty())
            <tfoot class="table-light fw-bold">
                <tr><td colspan="4" class="text-end">Totals</td><td class="text-end">{{ $cur }}{{ number_format($total, 2) }}</td><td class="text-end">{{ $cur }}{{ number_format($paid, 2) }}</td><td class="text-end">{{ $cur }}{{ number_format($total - $paid, 2) }}</td></tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
