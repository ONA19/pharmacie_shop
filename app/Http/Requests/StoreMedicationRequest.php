<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicationRequest extends FormRequest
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
            'sku' => ['required', 'string', 'max:40', 'unique:medications,sku'],
            'name' => ['required', 'string', 'max:150'],
            'generic_name' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'dosage' => ['nullable', 'string', 'max:80'],
            'form' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'requires_prescription' => ['boolean'],
            'expires_at' => ['nullable', 'date', 'after:today'],
            'manufacturer' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sku.unique' => 'Ce code SKU existe déjà dans le catalogue.',
            'price.min' => 'Le prix doit être strictement positif.',
            'expires_at.after' => 'La date de péremption doit être future.',
            'image.max' => 'La photo du médicament ne doit pas dépasser 10 Mo.',
            'image.image' => 'Le fichier sélectionné doit être une image.',
            'image.mimes' => 'La photo doit être au format JPG, PNG ou WebP.',
        ];
    }
}
