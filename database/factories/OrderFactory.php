<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 10, 80);
        $deliveryFee = 4.90;

        return [
            'order_number' => Order::generateOrderNumber(),
            'user_id' => null,
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->phoneNumber(),
            'customer_email' => fake()->safeEmail(),
            'delivery_address' => fake()->streetAddress(),
            'delivery_city' => fake()->city(),
            'delivery_notes' => fake()->optional()->sentence(),
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total_amount' => round($subtotal + $deliveryFee, 2),
            'status' => OrderStatus::Pending,
            'payment_method' => fake()->randomElement(PaymentMethod::cases()),
            'payment_status' => PaymentStatus::Pending,
            'requires_prescription_verification' => false,
            'ordered_at' => now(),
        ];
    }
}
