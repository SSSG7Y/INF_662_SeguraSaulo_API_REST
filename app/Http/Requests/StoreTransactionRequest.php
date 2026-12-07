<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:ingreso,egreso,ahorro',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
        ];
    }
}