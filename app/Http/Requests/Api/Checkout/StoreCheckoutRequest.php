<?php

namespace App\Http\Requests\Api\Checkout;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['nullable', 'string', Rule::in(['cod', 'bank_transfer', 'ewallet', 'manual'])],
        ];
    }
}
