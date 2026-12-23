<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'delivery_city' => ['required', 'string', 'max:100'],
            'delivery_notes' => ['nullable', 'string', 'max:1000'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'prescription_path' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medication_id' => ['required', 'integer', 'distinct', 'exists:medications,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'La commande doit contenir au moins un médicament.',
            'items.*.medication_id.distinct' => 'Un même médicament ne peut pas être dupliqué dans la commande.',
            'items.*.quantity.min' => 'La quantité doit être au minimum de 1.',
        ];
    }
}
