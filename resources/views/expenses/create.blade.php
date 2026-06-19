@extends('layouts.app')
@section('title', 'New Expense')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('expenses.index') }}">Expenses</a></li>
<li class="breadcrumb-item active">New</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h6 class="mb-0">Record Expense</h6></div>
    <div class="card-body">
        <form action="{{ route('expenses.store') }}" method="POST">@include('expenses._form')</form>
    </div>
</div>
@endsection
