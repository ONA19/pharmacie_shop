<?php

namespace App\Http\Requests;

use App\Enums\DeliveryStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDeliveryRequest extends FormRequest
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
            'order_id' => ['required', 'integer', 'exists:orders,id', 'unique:deliveries,order_id'],
            'courier_id' => ['nullable', 'integer', 'exists:users,id'],
            'courier_name' => ['required_without:courier_id', 'nullable', 'string', 'max:120'],
            'courier_phone' => ['nullable', 'string', 'max:30'],
            'scheduled_at' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::enum(DeliveryStatus::class)],
        ];
    }
}
