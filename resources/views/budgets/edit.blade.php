@extends('layouts.app')
@section('title', 'Edit Budget')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('budgets.index') }}">Budgets</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h6 class="mb-0">Edit Budget</h6></div>
    <div class="card-body">
        <form action="{{ route('budgets.update', $budget) }}" method="POST">@method('PUT')@include('budgets._form')</form>
    </div>
</div>
@endsection
