@extends('layouts.app')
@section('title', 'Purchase Invoices')
@section('breadcrumbs')<li class="breadcrumb-item active">Purchase Invoices</li>@endsection

@section('content')
@php $cur = config('app.currency_symbol','₹'); @endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h6 class="mb-0">Purchase Invoices</h6>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All statuses</option>
                    @foreach (['pending','partial','paid','overdue'] as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search #/supplier...">
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('purchase-invoices.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> New</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Invoice #</th><th>Supplier</th><th>Date</th><th>Due</th><th class="text-end">Total</th><th class="text-end">Balance</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    @php
                        $badge = match($invoice->status) { 'paid' => 'success', 'partial' => 'info', 'overdue' => 'danger', default => 'secondary' };
                    @endphp
                    <tr>
                        <td class="fw-semibold"><a href="{{ route('purchase-invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></td>
                        <td>{{ $invoice->supplier?->name ?? '—' }}</td>
                        <td>{{ $invoice->invoice_date?->format('d M Y') }}</td>
                        <td>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($invoice->grand_total, 2) }}</td>
                        <td class="text-end">{{ $cur }}{{ number_format($invoice->balance_due, 2) }}</td>
                        <td><span class="badge bg-{{ $badge }} text-capitalize">{{ $invoice->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('purchase-invoices.show', $invoice) }}" class="btn btn-sm btn-light border" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('purchase-invoices.edit', $invoice) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="{{ route('purchase-invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-light border" title="Print"><i class="bi bi-printer"></i></a>
                            <form action="{{ route('purchase-invoices.destroy', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this invoice?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No sales invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $invoices->links() }}</div>
</div>
@endsection
