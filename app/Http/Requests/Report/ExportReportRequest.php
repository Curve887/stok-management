<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['items', 'low_stock', 'transactions'])],
            'format' => ['required', Rule::in(['pdf', 'excel'])],
            'async' => ['sometimes', 'boolean'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'low_stock' => ['sometimes', 'boolean'],
        ];
    }
}
