@extends('layouts.app')
@section('title', 'Customer Details')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}" class="text-decoration-none">Customers</a></li>
    <li class="breadcrumb-item active">{{ $customer->name }}</li>
@endsection
@php $cur = config('app.currency_symbol', '₹'); @endphp
@section('content')
<div class="row g-3">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="mb-3">{{ $customer->name }}</h6>
            <dl class="row mb-0 small">
                <dt class="col-5">Company</dt><dd class="col-7">{{ $customer->company_name ?: '—' }}</dd>
                <dt class="col-5">Email</dt><dd class="col-7">{{ $customer->email ?: '—' }}</dd>
                <dt class="col-5">Phone</dt><dd class="col-7">{{ $customer->phone ?: '—' }}</dd>
                <dt class="col-5">GST</dt><dd class="col-7">{{ $customer->gst_number ?: '—' }}</dd>
                <dt class="col-5">Address</dt><dd class="col-7">{{ $customer->address ?: '—' }}</dd>
                <dt class="col-5">Status</dt><dd class="col-7"><span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($customer->status) }}</span></dd>
            </dl>
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-primary mt-3"><i class="bi bi-pencil"></i> Edit</a>
        </div></div>
    </div>
    <div class="col-md-7">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="mb-3">Recent Sales Invoices</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Invoice #</th><th>Date</th><th class="text-end">Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($customer->salesInvoices as $inv)
                            <tr>
                                <td><a href="{{ route('sales-invoices.show', $inv) }}">{{ $inv->invoice_number }}</a></td>
                                <td>{{ $inv->invoice_date->format('d M Y') }}</td>
                                <td class="text-end">{{ $cur }}{{ number_format($inv->grand_total, 2) }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst($inv->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div></div>
    </div>
</div>
@endsection
