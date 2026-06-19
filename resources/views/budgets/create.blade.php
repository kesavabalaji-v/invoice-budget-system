@extends('layouts.app')
@section('title', 'New Budget')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('budgets.index') }}">Budgets</a></li>
<li class="breadcrumb-item active">New</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h6 class="mb-0">Create Budget</h6></div>
    <div class="card-body">
        <form action="{{ route('budgets.store') }}" method="POST">@include('budgets._form')</form>
    </div>
</div>
@endsection
