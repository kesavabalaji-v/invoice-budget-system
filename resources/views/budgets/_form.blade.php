@csrf
@php
    $months = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Budget Name <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $budget->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Budget Amount <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="budget_amount" value="{{ old('budget_amount', $budget->budget_amount ?? '0.00') }}" class="form-control @error('budget_amount') is-invalid @enderror" required>
        @error('budget_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Month <span class="text-danger">*</span></label>
        <select name="month" class="form-select @error('month') is-invalid @enderror">
            @foreach ($months as $num => $label)
                <option value="{{ $num }}" @selected((int) old('month', $budget->month ?? now()->month) === $num)>{{ $label }}</option>
            @endforeach
        </select>
        @error('month')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Year <span class="text-danger">*</span></label>
        <input type="number" name="year" value="{{ old('year', $budget->year ?? now()->year) }}" class="form-control @error('year') is-invalid @enderror" required>
        @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $budget->notes ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
    <a href="{{ route('budgets.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
