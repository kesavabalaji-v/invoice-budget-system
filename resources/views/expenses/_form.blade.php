@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Budget <span class="text-danger">*</span></label>
        <select name="budget_id" class="form-select @error('budget_id') is-invalid @enderror" required>
            <option value="">— Select budget —</option>
            @foreach ($budgets as $b)
                <option value="{{ $b->id }}" @selected((int) old('budget_id', $expense->budget_id ?? 0) === $b->id)>{{ $b->name }} ({{ $b->period_label }})</option>
            @endforeach
        </select>
        @error('budget_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Expense Name <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $expense->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Expense Date <span class="text-danger">*</span></label>
        <input type="date" name="expense_date" value="{{ old('expense_date', isset($expense) ? $expense->expense_date?->format('Y-m-d') : now()->format('Y-m-d')) }}" class="form-control @error('expense_date') is-invalid @enderror" required>
        @error('expense_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Amount <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', $expense->amount ?? '0.00') }}" class="form-control @error('amount') is-invalid @enderror" required>
        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $expense->notes ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
    <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
