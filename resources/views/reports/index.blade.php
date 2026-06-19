@extends('layouts.app')
@section('title', 'Reports')
@section('breadcrumbs')<li class="breadcrumb-item active">Reports</li>@endsection

@section('content')
<div class="row g-3">
    @php
        $cards = [
            ['reports.sales', 'Sales Report', 'Revenue by customer, date range and status.', 'bi-graph-up-arrow', 'primary'],
            ['reports.purchases', 'Purchase Report', 'Spend by supplier, date range and status.', 'bi-cart-check', 'dark'],
            ['reports.expenses', 'Expense Report', 'Expenses grouped by budget and period.', 'bi-receipt', 'danger'],
            ['reports.budgetUtilization', 'Budget Utilization', 'Budget vs spend with utilization %.', 'bi-pie-chart', 'success'],
            ['reports.paymentStatus', 'Payment Status', 'Outstanding balances across all invoices.', 'bi-cash-stack', 'info'],
        ];
    @endphp
    @foreach ($cards as [$route, $title, $desc, $icon, $color])
        <div class="col-md-6 col-lg-4">
            <a href="{{ route($route) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <span class="badge bg-{{ $color }} fs-5 p-2"><i class="bi {{ $icon }}"></i></span>
                            <h6 class="mb-0 text-dark">{{ $title }}</h6>
                        </div>
                        <p class="text-muted small mb-0">{{ $desc }}</p>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
@endsection
