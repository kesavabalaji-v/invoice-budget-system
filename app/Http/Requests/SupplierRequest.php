<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $supplierId = $this->route('supplier')?->id;

        return [
            'name'         => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'email'        => ['nullable', 'email', 'max:255', Rule::unique('suppliers', 'email')->ignore($supplierId)->whereNull('deleted_at')],
            'phone'        => ['nullable', 'string', 'max:20'],
            'address'      => ['nullable', 'string', 'max:1000'],
            'gst_number'   => ['nullable', 'string', 'max:20'],
            'status'       => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
