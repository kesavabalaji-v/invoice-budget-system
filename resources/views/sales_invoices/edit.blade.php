@extends('layouts.app')
@section('title', 'Edit Sales Invoice')
@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('sales-invoices.index') }}">Sales Invoices</a></li>
<li class="breadcrumb-item active">{{ $invoice->invoice_number }}</li>
@endsection

@section('content')
<form action="{{ route('sales-invoices.update', $invoice) }}" method="POST">
    @csrf @method('PUT')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Edit Sales Invoice</h6>
            <span class="badge bg-light text-dark border">#{{ $invoice->invoice_number }}</span>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">— Select customer —</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" @selected((int) old('customer_id', $invoice->customer_id) === $c->id)>{{ $c->name }}{{ $c->company_name ? ' — '.$c->company_name : '' }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                    <input type="date" name="invoice_date" value="{{ old('invoice_date', $invoice->invoice_date?->format('Y-m-d')) }}" class="form-control @error('invoice_date') is-invalid @enderror" required>
                    @error('invoice_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}" class="form-control @error('due_date') is-invalid @enderror">
                    @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            @include('partials.invoice_line_items')

            <div class="mt-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" rows="2" class="form-control">{{ old('notes', $invoice->notes) }}</textarea>
            </div>
        </div>
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update Invoice</button>
            <a href="{{ route('sales-invoices.show', $invoice) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection
