@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Customer Name <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Company Name</label>
        <input type="text" name="company_name" value="{{ old('company_name', $customer->company_name ?? '') }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" class="form-control">
    </div>
    <div class="col-md-8">
        <label class="form-label">Address</label>
        <textarea name="address" rows="2" class="form-control">{{ old('address', $customer->address ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">GST Number</label>
        <input type="text" name="gst_number" value="{{ old('gst_number', $customer->gst_number ?? '') }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select">
            @foreach (['active', 'inactive'] as $s)
                <option value="{{ $s }}" @selected(old('status', $customer->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
