<?php
namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'currency'     => 'required|string',
            'payment_type' => 'required|in:monthly,yearly',
            'trial_days'   => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'Plan name is required',
            'price.numeric'         => 'Price must be a number',
            'currency.required'     => 'Currency required',
            'payment_type.required' => 'Payment Type required',
        ];
    }
}
