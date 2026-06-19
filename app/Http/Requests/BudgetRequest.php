<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $budgetId = $this->route('budget')?->id;

        return [
            'name'          => ['required', 'string', 'max:255'],
            'month'         => ['required', 'integer', 'between:1,12'],
            'year'          => ['required', 'integer', 'between:2000,2100'],
            'budget_amount' => ['required', 'numeric', 'min:0'],
            'notes'         => ['nullable', 'string', 'max:2000'],
        ];
    }
}
