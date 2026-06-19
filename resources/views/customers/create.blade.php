@extends('layouts.app')
@section('title', 'New Customer')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}" class="text-decoration-none">Customers</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <h6 class="mb-3">Add Customer</h6>
    <form action="{{ route('customers.store') }}" method="POST">@include('customers._form')</form>
</div></div>
@endsection
