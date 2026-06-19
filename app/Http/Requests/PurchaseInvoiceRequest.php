<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id'  => ['required', 'exists:suppliers,id'],
            'invoice_date' => ['required', 'date'],
            'due_date'     => ['nullable', 'date', 'after_or_equal:invoice_date'],
            'notes'        => ['nullable', 'string', 'max:2000'],

            'items'                        => ['required', 'array', 'min:1'],
            'items.*.product_id'           => ['required', 'exists:products,id'],
            'items.*.quantity'             => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price'           => ['required', 'numeric', 'min:0'],
            'items.*.tax_percentage'       => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.discount_percentage'  => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Add at least one line item to the invoice.',
            'items.min'      => 'Add at least one line item to the invoice.',
        ];
    }
}
