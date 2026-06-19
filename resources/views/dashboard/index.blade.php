@extends('layouts.app')
@section('title', 'Dashboard')

@php $cur = config('app.currency_symbol', '₹'); @endphp

@section('content')
<div class="row g-3 mb-3">
    @php
        $cards = [
            ['Total Sales', $metrics['total_sales'], 'bi-cart-check', 'primary'],
            ['Total Purchases', $metrics['total_purchases'], 'bi-bag-check', 'info'],
            ['Total Expenses', $metrics['total_expenses'], 'bi-credit-card', 'warning'],
            ['Total Budget', $metrics['total_budget'], 'bi-wallet2', 'secondary'],
            ['Remaining Budget', $metrics['remaining_budget'], 'bi-piggy-bank', 'success'],
            ['Pending Payments', $metrics['pending_payments'], 'bi-hourglass-split', 'danger'],
        ];
    @endphp
    @foreach ($cards as [$label, $value, $icon, $color])
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card kpi-card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="kpi-icon bg-{{ $color }}-subtle text-{{ $color }} me-3"><i class="bi {{ $icon }}"></i></div>
                <div>
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-5 fw-bold">{{ $cur }}{{ number_format($value, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm text-center"><div class="card-body">
            <div class="text-muted small">Paid Invoices</div>
            <div class="fs-3 fw-bold text-success">{{ $metrics['paid_invoices'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm text-center"><div class="card-body">
            <div class="text-muted small">Overdue Invoices</div>
            <div class="fs-3 fw-bold text-danger">{{ $metrics['overdue_invoices'] }}</div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        {{-- Exchange Rate Widget --}}
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between">
                <span class="text-muted small">Exchange Rates (base {{ $rates['base'] }})</span>
                <i class="bi bi-currency-exchange text-primary"></i>
            </div>
            @if ($rates['error'])
                <div class="small text-danger mt-2">Live rates unavailable.</div>
            @else
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @foreach ($rates['rates'] as $code => $rate)
                        <span class="badge bg-light text-dark border">1 {{ $rates['base'] }} = {{ $rate }} {{ $code }}</span>
                    @endforeach
                </div>
                @if ($rates['updated_at'])
                    <div class="small text-muted mt-2">Updated: {{ $rates['updated_at'] }}</div>
                @endif
            @endif
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="card-title">Monthly Sales ({{ $chartYear }})</h6>
            <canvas id="salesChart" height="140"></canvas>
        </div></div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="card-title">Monthly Purchases ({{ $chartYear }})</h6>
            <canvas id="purchaseChart" height="140"></canvas>
        </div></div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="card-title">Monthly Expenses ({{ $chartYear }})</h6>
            <canvas id="expenseChart" height="140"></canvas>
        </div></div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="card-title">Budget vs Expense ({{ $chartYear }})</h6>
            <canvas id="budgetChart" height="140"></canvas>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const charts = @json($charts);

    const baseOpts = {
        responsive: true,
        plugins: { legend: { display: true, position: 'bottom' } },
        scales: { y: { beginAtZero: true } }
    };

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: { labels: charts.labels, datasets: [{
            label: 'Sales', data: charts.sales, borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,.15)', fill: true, tension: .3
        }]},
        options: baseOpts
    });

    new Chart(document.getElementById('purchaseChart'), {
        type: 'line',
        data: { labels: charts.labels, datasets: [{
            label: 'Purchases', data: charts.purchases, borderColor: '#0dcaf0',
            backgroundColor: 'rgba(13,202,240,.15)', fill: true, tension: .3
        }]},
        options: baseOpts
    });

    new Chart(document.getElementById('expenseChart'), {
        type: 'bar',
        data: { labels: charts.labels, datasets: [{
            label: 'Expenses', data: charts.expenses, backgroundColor: '#ffc107'
        }]},
        options: baseOpts
    });

    new Chart(document.getElementById('budgetChart'), {
        type: 'bar',
        data: { labels: charts.labels, datasets: [
            { label: 'Budget', data: charts.budget_vs_expense.budget, backgroundColor: '#6c757d' },
            { label: 'Expense', data: charts.budget_vs_expense.expense, backgroundColor: '#dc3545' }
        ]},
        options: baseOpts
    });
</script>
@endpush
