@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Product Name <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">SKU <span class="text-danger">*</span></label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="form-control @error('sku') is-invalid @enderror" required>
        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="2" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Price <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '0.00') }}" class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Tax Percentage</label>
        <input type="number" step="0.01" min="0" max="100" name="tax_percentage" value="{{ old('tax_percentage', $product->tax_percentage ?? '0.00') }}" class="form-control @error('tax_percentage') is-invalid @enderror">
        @error('tax_percentage')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select">
            @foreach (['active', 'inactive'] as $s)
                <option value="{{ $s }}" @selected(old('status', $product->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
