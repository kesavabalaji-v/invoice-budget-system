<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 32px; font-size: 13px; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
        .inv-title { letter-spacing: 1px; }
    </style>
</head>
<body onload="window.print()">
@php $cur = config('app.currency_symbol','₹'); @endphp
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h3 class="inv-title mb-0">{{ config('app.name') }}</h3>
        <div class="text-muted">Tax Invoice</div>
    </div>
    <div class="text-end">
        <h5 class="mb-0">{{ $invoice->invoice_number }}</h5>
        <div class="small">Date: {{ $invoice->invoice_date?->format('d M Y') }}</div>
        <div class="small">Due: {{ $invoice->due_date?->format('d M Y') ?? '—' }}</div>
        <div class="small text-capitalize">Status: {{ $invoice->status }}</div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-6">
        <div class="text-muted small">Supplier</div>
        <div class="fw-semibold">{{ $invoice->supplier?->name }}</div>
        <div>{{ $invoice->supplier?->company_name }}</div>
        <div>{{ $invoice->supplier?->address }}</div>
        <div>{{ $invoice->supplier?->email }} {{ $invoice->supplier?->phone }}</div>
        @if ($invoice->supplier?->gst_number)<div>GSTIN: {{ $invoice->supplier->gst_number }}</div>@endif
    </div>
</div>

<table class="table table-bordered">
    <thead class="table-light">
        <tr><th>#</th><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Tax %</th><th class="text-end">Disc %</th><th class="text-end">Line Total</th></tr>
    </thead>
    <tbody>
        @foreach ($invoice->items as $n => $item)
            <tr>
                <td>{{ $n + 1 }}</td>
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

<div class="row justify-content-end">
    <div class="col-5">
        <table class="table table-sm">
            <tr><td>Subtotal</td><td class="text-end">{{ $cur }}{{ number_format($invoice->subtotal, 2) }}</td></tr>
            <tr><td>Discount</td><td class="text-end">−{{ $cur }}{{ number_format($invoice->discount_amount, 2) }}</td></tr>
            <tr><td>Tax</td><td class="text-end">{{ $cur }}{{ number_format($invoice->tax_amount, 2) }}</td></tr>
            <tr class="fw-bold border-top"><td>Grand Total</td><td class="text-end">{{ $cur }}{{ number_format($invoice->grand_total, 2) }}</td></tr>
            <tr><td>Paid</td><td class="text-end">{{ $cur }}{{ number_format($invoice->paid_amount, 2) }}</td></tr>
            <tr class="fw-bold"><td>Balance Due</td><td class="text-end">{{ $cur }}{{ number_format($invoice->balance_due, 2) }}</td></tr>
        </table>
    </div>
</div>

@if ($invoice->notes)<p class="small text-muted mt-3">{{ $invoice->notes }}</p>@endif

<div class="no-print mt-4 text-center">
    <button class="btn btn-primary" onclick="window.print()">Print</button>
    <a href="{{ route('purchase-invoices.show', $invoice) }}" class="btn btn-outline-secondary">Back</a>
</div>
</body>
</html>
