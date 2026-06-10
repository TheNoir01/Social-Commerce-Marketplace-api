<?php

namespace App\Http\Requests\Api\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'price.required' => 'Product price is required.',
            'price.numeric' => 'Product price must be numeric.',
            'price.min' => 'Product price cannot be negative.',
            'description.string' => 'Product description must be a string.',
            'stock.required' => 'Product stock is required.',
            'stock.integer' => 'Product stock must be an integer.',
            'stock.min' => 'Product stock cannot be negative.',
        ];
    }
}
