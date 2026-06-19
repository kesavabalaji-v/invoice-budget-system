@extends('layouts.app')
@section('title', 'New Supplier')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Suppliers</a></li>
<li class="breadcrumb-item active">New</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h6 class="mb-0">Create Supplier</h6></div>
    <div class="card-body">
        <form action="{{ route('suppliers.store') }}" method="POST">
            @include('suppliers._form')
        </form>
    </div>
</div>
@endsection
