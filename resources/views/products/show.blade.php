@extends('layouts.app')
@section('title', 'Product Details')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
<li class="breadcrumb-item active">{{ $product->name }}</li>
@endsection

@section('content')
@php $cur = config('app.currency_symbol','₹'); @endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">{{ $product->name }}</h6>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-3 text-muted">SKU</dt><dd class="col-9"><code>{{ $product->sku }}</code></dd>
            <dt class="col-3 text-muted">Description</dt><dd class="col-9">{{ $product->description ?: '—' }}</dd>
            <dt class="col-3 text-muted">Price</dt><dd class="col-9">{{ $cur }}{{ number_format($product->price, 2) }}</dd>
            <dt class="col-3 text-muted">Tax Percentage</dt><dd class="col-9">{{ number_format($product->tax_percentage, 2) }}%</dd>
            <dt class="col-3 text-muted">Status</dt><dd class="col-9"><span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($product->status) }}</span></dd>
        </dl>
    </div>
</div>
@endsection
