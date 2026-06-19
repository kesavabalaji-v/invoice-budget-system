@extends('layouts.app')
@section('title', 'Payments')
@section('breadcrumbs')<li class="breadcrumb-item active">Payments</li>@endsection

@section('content')
@php
    $cur = config('app.currency_symbol','₹');
    $methods = ['cash'=>'Cash','bank_transfer'=>'Bank Transfer','cheque'=>'Cheque','upi'=>'UPI','card'=>'Card','other'=>'Other'];
@endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h6 class="mb-0">Payments</h6>
        <form method="GET" class="d-flex gap-2">
            <select name="method" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All methods</option>
                @foreach ($methods as $v=>$l)
                    <option value="{{ $v }}" @selected($method === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Invoice</th><th>Type</th><th>Method</th><th>Reference</th><th class="text-end">Amount</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    @php
                        $payable = $payment->payable;
                        $isSales = $payment->payable_type === \App\Models\SalesInvoice::class;
                        $route = $isSales ? 'sales-invoices.show' : 'purchase-invoices.show';
                    @endphp
                    <tr>
                        <td>{{ $payment->payment_date?->format('d M Y') }}</td>
                        <td>
                            @if ($payable)
                                <a href="{{ route($route, $payable) }}">{{ $payable->invoice_number }}</a>
                            @else <span class="text-muted">—</span> @endif
                        </td>
                        <td><span class="badge bg-{{ $isSales ? 'primary' : 'dark' }}">{{ $isSales ? 'Sales' : 'Purchase' }}</span></td>
                        <td>{{ $methods[$payment->payment_method] ?? ucfirst($payment->payment_method) }}</td>
                        <td>{{ $payment->reference_number ?: '—' }}</td>
                        <td class="text-end fw-semibold">{{ $cur }}{{ number_format($payment->amount, 2) }}</td>
                        <td class="text-end">
                            <form action="{{ route('payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Remove this payment? Invoice status will be recalculated.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light border text-danger" title="Remove"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No payments recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
</div>
@endsection
