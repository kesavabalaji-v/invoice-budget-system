@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Suppliers</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h6 class="mb-0">Edit Supplier</h6></div>
    <div class="card-body">
        <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
            @method('PUT')
            @include('suppliers._form')
        </form>
    </div>
</div>
@endsection
