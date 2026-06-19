@extends('layouts.app')
@section('title', 'Payment Status Report')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
<li class="breadcrumb-item active">Payment Status</li>
@endsection

@section('content')
@php
    $cur = config('app.currency_symbol','₹');
    $totalDue = $rows->sum('balance');
@endphp
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small">From</label><input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-3"><label class="form-label small">To</label><input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control form-control-sm"></div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach (['pending','partial','paid','overdue'] as $s)<option value="{{ $s }}" @selected(($filters['status'] ?? null) === $s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('reports.paymentStatus') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i></button>
            </div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Type</th><th>Invoice #</th><th>Party</th><th>Date</th><th>Due</th><th>Status</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Balance</th></tr></thead>
            <tbody>
                @forelse ($rows as $r)
                    @php $badge = match($r['status']) { 'paid' => 'success', 'partial' => 'info', 'overdue' => 'danger', default => 'secondary' }; @endphp
                    <tr>
                        <td><span class="badge bg-{{ $r['type'] === 'Sales' ? 'primary' : 'dark' }}">{{ $r['type'] }}</span></td>
                        <td>{{ $r['invoice_number'] }}</td>
                        <td>{{ $r['party'] ?? '—' }}</td>
                        <td>{{ $r['invoice_date']?->format('d M Y') }}</td>
                        <td>{{ $r['due_date']?->format('d M Y') ?? '—' }}</td>
                        <td><span class="badge bg-{{ $badge }} text-capitalize">{{ $r['status'] }}</span></td>
                        <td class="text-end">{{ $cur }}{{ number_format($r['grand_total'], 2) }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($r['paid_amount'], 2) }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($r['balance'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No records for the selected filters.</td></tr>
                @endforelse
            </tbody>
            @if ($rows->isNotEmpty())
            <tfoot class="table-light fw-bold"><tr><td colspan="8" class="text-end">Total Outstanding</td><td class="text-end">{{ $cur }}{{ number_format($totalDue, 2) }}</td></tr></tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
