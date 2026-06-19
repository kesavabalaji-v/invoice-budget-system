@extends('layouts.app')
@section('title', 'Supplier Details')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Suppliers</a></li>
<li class="breadcrumb-item active">{{ $supplier->name }}</li>
@endsection

@section('content')
@php $cur = config('app.currency_symbol','₹'); @endphp
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $supplier->name }}</h6>
                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Company</dt><dd class="col-7">{{ $supplier->company_name ?: '—' }}</dd>
                    <dt class="col-5 text-muted">Email</dt><dd class="col-7">{{ $supplier->email ?: '—' }}</dd>
                    <dt class="col-5 text-muted">Phone</dt><dd class="col-7">{{ $supplier->phone ?: '—' }}</dd>
                    <dt class="col-5 text-muted">GST Number</dt><dd class="col-7">{{ $supplier->gst_number ?: '—' }}</dd>
                    <dt class="col-5 text-muted">Address</dt><dd class="col-7">{{ $supplier->address ?: '—' }}</dd>
                    <dt class="col-5 text-muted">Status</dt><dd class="col-7"><span class="badge bg-{{ $supplier->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($supplier->status) }}</span></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0">Recent Purchase Invoices</h6></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Invoice #</th><th>Date</th><th class="text-end">Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($supplier->purchaseInvoices as $inv)
                            <tr>
                                <td><a href="{{ route('purchase-invoices.show', $inv) }}">{{ $inv->invoice_number }}</a></td>
                                <td>{{ $inv->invoice_date?->format('d M Y') }}</td>
                                <td class="text-end">{{ $cur }}{{ number_format($inv->grand_total, 2) }}</td>
                                <td><span class="badge bg-secondary text-capitalize">{{ $inv->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No purchase invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
