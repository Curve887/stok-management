<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'exists:items,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'used_for' => ['nullable', 'string', 'max:255'],
            'used_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
