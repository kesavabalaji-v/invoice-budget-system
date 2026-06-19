@extends('layouts.app')
@section('title', 'Edit Customer')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}" class="text-decoration-none">Customers</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <h6 class="mb-3">Edit Customer</h6>
    <form action="{{ route('customers.update', $customer) }}" method="POST">@method('PUT')@include('customers._form')</form>
</div></div>
@endsection
