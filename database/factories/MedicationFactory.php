<?php

namespace Database\Factories;

use App\Models\Medication;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Medication>
 */
class MedicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sku' => 'MED-'.Str::upper(Str::random(6)),
            'name' => fake()->words(2, true).' 500mg',
            'generic_name' => fake()->word(),
            'category' => fake()->randomElement(['Antalgique', 'Antibiotique', 'Vitamines', 'Respiratoire', 'Dermatologie', 'Hygiène']),
            'dosage' => fake()->randomElement(['250mg', '400mg', '500mg', '1000mg', '100ml']),
            'form' => fake()->randomElement(['Comprimé', 'Gélule', 'Sirop', 'Spray', 'Crème', 'Flacon']),
            'description' => fake()->sentence(12),
            'price' => fake()->randomFloat(2, 2.50, 45.00),
            'stock_quantity' => fake()->numberBetween(5, 120),
            'low_stock_threshold' => 10,
            'requires_prescription' => fake()->boolean(30),
            'expires_at' => fake()->dateTimeBetween('+6 months', '+3 years')->format('Y-m-d'),
            'manufacturer' => fake()->company(),
            'is_active' => true,
        ];
    }

    public function prescriptionRequired(): static
    {
        return $this->state(fn () => ['requires_prescription' => true]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock_quantity' => 0]);
    }
}
