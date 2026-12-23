<?php

namespace Database\Factories;

use App\Enums\DeliveryStatus;
use App\Models\Delivery;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Delivery>
 */
class DeliveryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tracking_code' => 'TRK-'.Str::upper(Str::random(8)),
            'order_id' => Order::factory(),
            'courier_id' => null,
            'courier_name' => fake()->name(),
            'courier_phone' => fake()->phoneNumber(),
            'status' => DeliveryStatus::Assigned,
            'scheduled_at' => now()->addHours(2),
        ];
    }
}
