<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_phone' => ['required', 'string', 'regex:/^\+?[0-9 \-]{8,20}$/'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'digits:5'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'notes' => ['nullable', 'string', 'max:500'],
            'save_address' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_phone.regex' => 'Enter a phone number with 8–20 digits.',
            'shipping_postal_code.digits' => 'Indonesian postal codes have 5 digits.',
        ];
    }

    public function attributes(): array
    {
        return [
            'shipping_name' => 'recipient name',
            'shipping_phone' => 'phone number',
            'shipping_address' => 'address',
            'shipping_city' => 'city',
            'shipping_postal_code' => 'postal code',
        ];
    }
}
