<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMedicationRequest extends FormRequest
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
        $medication = $this->route('medication');

        return [
            'sku' => ['sometimes', 'string', 'max:40', Rule::unique('medications', 'sku')->ignore($medication)],
            'name' => ['sometimes', 'string', 'max:150'],
            'generic_name' => ['nullable', 'string', 'max:150'],
            'category' => ['sometimes', 'string', 'max:80'],
            'dosage' => ['nullable', 'string', 'max:80'],
            'form' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['sometimes', 'numeric', 'min:0.01', 'max:99999.99'],
            'stock_quantity' => ['sometimes', 'integer', 'min:0', 'max:1000000'],
            'low_stock_threshold' => ['sometimes', 'integer', 'min:0', 'max:100000'],
            'requires_prescription' => ['sometimes', 'boolean'],
            'expires_at' => ['nullable', 'date'],
            'manufacturer' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image.max' => 'La photo du médicament ne doit pas dépasser 10 Mo.',
            'image.image' => 'Le fichier sélectionné doit être une image.',
            'image.mimes' => 'La photo doit être au format JPG, PNG ou WebP.',
        ];
    }
}
