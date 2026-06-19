<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'           => ['required', 'string', 'max:255'],
            'sku'            => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($productId)->whereNull('deleted_at')],
            'description'    => ['nullable', 'string', 'max:2000'],
            'price'          => ['required', 'numeric', 'min:0'],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'status'         => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
