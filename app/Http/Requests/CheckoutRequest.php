<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'  => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:160'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'address'        => ['required', 'string', 'max:255'],
            'city'           => ['required', 'string', 'max:120'],
            'postal_code'    => ['required', 'string', 'max:20'],
        ];
    }
}
