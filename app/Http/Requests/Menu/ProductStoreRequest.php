<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
    'category_id'                => ['required', 'integer', 'exists:categories,id'],
    'name'                       => ['required', 'string', 'max:255'],
    'description'                => ['nullable', 'string', 'max:1000'],
    'price'                      => ['required', 'numeric', 'min:0'],
    'image'                      => ['nullable', 'image', 'max:4096'], // 4MB
    'is_available'               => ['boolean'],

    // Options Validation (Nested Array)
    'options'                    => ['nullable', 'array'],
    'options.*.name'             => ['required_with:options', 'string', 'max:255'],
    'options.*.price_adjustment' => ['required_with:options', 'numeric'],
];
    }
}
