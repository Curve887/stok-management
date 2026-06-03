<?php

namespace App\Http\Requests\Stock;

use App\Enums\AdjustmentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'exists:items,id'],
            'adjustment_type' => ['required', Rule::enum(AdjustmentType::class)],
            'qty' => ['required', 'integer', 'min:1'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
