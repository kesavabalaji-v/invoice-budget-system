@extends('layouts.app')
@section('title', 'Edit Product')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h6 class="mb-0">Edit Product</h6></div>
    <div class="card-body">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @method('PUT')
            @include('products._form')
        </form>
    </div>
</div>
@endsection
