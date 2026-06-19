@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->invoice_number)
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('purchase-invoices.index') }}">Purchase Invoices</a></li>
<li class="breadcrumb-item active">{{ $invoice->invoice_number }}</li>
@endsection

@section('content')
@php
    $cur = config('app.currency_symbol','₹');
    $badge = match($invoice->status) { 'paid' => 'success', 'partial' => 'info', 'overdue' => 'danger', default => 'secondary' };
@endphp
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h5 class="mb-0">{{ $invoice->invoice_number }} <span class="badge bg-{{ $badge }} text-capitalize align-middle">{{ $invoice->status }}</span></h5>
    <div class="d-flex gap-2">
        <a href="{{ route('purchase-invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> Print</a>
        <a href="{{ route('purchase-invoices.edit', $invoice) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Supplier</div>
                        <div class="fw-semibold">{{ $invoice->supplier?->name }}</div>
                        <div class="small">{{ $invoice->supplier?->company_name }}</div>
                        <div class="small">{{ $invoice->supplier?->email }}</div>
                        @if ($invoice->supplier?->gst_number)<div class="small">GST: {{ $invoice->supplier->gst_number }}</div>@endif
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <div class="small"><span class="text-muted">Invoice Date:</span> {{ $invoice->invoice_date?->format('d M Y') }}</div>
                        <div class="small"><span class="text-muted">Due Date:</span> {{ $invoice->due_date?->format('d M Y') ?? '—' }}</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                            <tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Tax %</th><th class="text-end">Disc %</th><th class="text-end">Line Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->product?->name ?? '—' }}</td>
                                    <td class="text-end">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</td>
                                    <td class="text-end">{{ $cur }}{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end">{{ number_format($item->tax_percentage, 2) }}%</td>
                                    <td class="text-end">{{ number_format($item->discount_percentage, 2) }}%</td>
                                    <td class="text-end">{{ $cur }}{{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <table class="table table-sm">
                            <tr><td class="text-muted">Subtotal</td><td class="text-end">{{ $cur }}{{ number_format($invoice->subtotal, 2) }}</td></tr>
                            <tr><td class="text-muted">Discount</td><td class="text-end">−{{ $cur }}{{ number_format($invoice->discount_amount, 2) }}</td></tr>
                            <tr><td class="text-muted">Tax</td><td class="text-end">{{ $cur }}{{ number_format($invoice->tax_amount, 2) }}</td></tr>
                            <tr class="fw-bold border-top"><td>Grand Total</td><td class="text-end">{{ $cur }}{{ number_format($invoice->grand_total, 2) }}</td></tr>
                            <tr><td class="text-muted">Paid</td><td class="text-end text-success">{{ $cur }}{{ number_format($invoice->paid_amount, 2) }}</td></tr>
                            <tr class="fw-bold"><td>Balance Due</td><td class="text-end {{ $invoice->balance_due > 0 ? 'text-danger' : 'text-success' }}">{{ $cur }}{{ number_format($invoice->balance_due, 2) }}</td></tr>
                        </table>
                    </div>
                </div>
                @if ($invoice->notes)<div class="small text-muted border-top pt-2">{{ $invoice->notes }}</div>@endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white"><h6 class="mb-0">Record Payment</h6></div>
            <div class="card-body">
                @if ($invoice->balance_due <= 0)
                    <div class="alert alert-success mb-0 py-2 small"><i class="bi bi-check-circle"></i> This invoice is fully paid.</div>
                @else
                    <form action="{{ route('payments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="payable_type" value="purchase">
                        <input type="hidden" name="payable_id" value="{{ $invoice->id }}">
                        <div class="mb-2">
                            <label class="form-label small">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" max="{{ $invoice->balance_due }}" name="amount" value="{{ number_format($invoice->balance_due, 2, '.', '') }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Date <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" value="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select form-select-sm" required>
                                @foreach (['cash'=>'Cash','bank_transfer'=>'Bank Transfer','cheque'=>'Cheque','upi'=>'UPI','card'=>'Card','other'=>'Other'] as $v=>$l)
                                    <option value="{{ $v }}">{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Reference #</label>
                            <input type="text" name="reference_number" class="form-control form-control-sm">
                        </div>
                        <button class="btn btn-sm btn-success w-100"><i class="bi bi-cash-coin"></i> Record Payment</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0">Payment History</h6></div>
            <ul class="list-group list-group-flush">
                @forelse ($invoice->payments as $payment)
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold">{{ $cur }}{{ number_format($payment->amount, 2) }}</div>
                            <div class="small text-muted">{{ $payment->payment_date?->format('d M Y') }} · {{ ucwords(str_replace('_',' ',$payment->payment_method)) }}{{ $payment->reference_number ? ' · '.$payment->reference_number : '' }}</div>
                        </div>
                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Remove this payment?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Remove"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </li>
                @empty
                    <li class="list-group-item text-muted small text-center py-3">No payments yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
