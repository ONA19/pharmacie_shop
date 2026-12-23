<?php

namespace Tests\Feature;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Mail\OrderConfirmationMail;
use App\Models\Medication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MediExpressApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_read_medication(): void
    {
        $payload = [
            'sku' => 'MED-TEST-100',
            'name' => 'Paracétamol Test 500mg',
            'generic_name' => 'Paracétamol',
            'category' => 'Antalgique',
            'price' => 3.40,
            'stock_quantity' => 50,
            'requires_prescription' => false,
            'expires_at' => now()->addYear()->toDateString(),
        ];

        $createResponse = $this->postJson('/api/v1/medications', $payload);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('data.sku', 'MED-TEST-100')
            ->assertJsonPath('data.price', 3.4)
            ->assertJsonPath('data.stock_quantity', 50);

        $id = $createResponse->json('data.id');

        $this->getJson("/api/v1/medications/{$id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Paracétamol Test 500mg');

        $this->getJson('/api/v1/medications?search=Paracétamol')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_medication_validation_rejects_invalid_payload(): void
    {
        $this->postJson('/api/v1/medications', [
            'sku' => '',
            'price' => -5,
            'stock_quantity' => -1,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sku', 'name', 'category', 'price', 'stock_quantity']);
    }

    public function test_can_create_order_decrement_stock_and_assign_delivery(): void
    {
        $med = Medication::factory()->prescriptionRequired()->create([
            'name' => 'Amoxicilline 500mg',
            'price' => 6.50,
            'stock_quantity' => 20,
        ]);

        $orderResponse = $this->postJson('/api/v1/orders', [
            'customer_name' => 'Claire Moreau',
            'customer_phone' => '+33 6 12 34 56 78',
            'delivery_address' => '15 Rue de la Paix',
            'delivery_city' => 'Paris',
            'payment_method' => PaymentMethod::Card->value,
            'items' => [
                ['medication_id' => $med->id, 'quantity' => 2],
            ],
        ]);

        $orderResponse
            ->assertCreated()
            ->assertJsonPath('data.amounts.subtotal', 13)
            ->assertJsonPath('data.amounts.delivery_fee', 4.9)
            ->assertJsonPath('data.amounts.total_amount', 17.9)
            ->assertJsonPath('data.requires_prescription_verification', true)
            ->assertJsonPath('data.status', OrderStatus::Pending->value);

        $this->assertSame(18, $med->fresh()->stock_quantity);

        $orderId = $orderResponse->json('data.id');

        $deliveryResponse = $this->postJson('/api/v1/deliveries', [
            'order_id' => $orderId,
            'courier_name' => 'Karim Haddad',
            'courier_phone' => '+33 6 55 44 33 22',
        ]);

        $deliveryResponse
            ->assertCreated()
            ->assertJsonPath('data.status', DeliveryStatus::Assigned->value);

        $deliveryId = $deliveryResponse->json('data.id');

        $this->patchJson("/api/v1/deliveries/{$deliveryId}/status", [
            'status' => DeliveryStatus::Delivered->value,
            'recipient_name' => 'Claire Moreau',
        ])
            ->assertOk()
            ->assertJsonPath('data.status', DeliveryStatus::Delivered->value);

        $this->getJson("/api/v1/orders/{$orderId}")
            ->assertOk()
            ->assertJsonPath('data.status', OrderStatus::Delivered->value);
    }

    public function test_cancelling_order_restores_stock(): void
    {
        $med = Medication::factory()->create(['stock_quantity' => 10, 'price' => 4.00]);

        $orderId = $this->postJson('/api/v1/orders', [
            'customer_name' => 'Lucas Bernard',
            'customer_phone' => '+33 6 00 11 22 33',
            'delivery_address' => '2 Place Bellecour',
            'delivery_city' => 'Lyon',
            'payment_method' => PaymentMethod::CashOnDelivery->value,
            'items' => [
                ['medication_id' => $med->id, 'quantity' => 3],
            ],
        ])->assertCreated()->json('data.id');

        $this->assertSame(7, $med->fresh()->stock_quantity);

        $this->patchJson("/api/v1/orders/{$orderId}/status", [
            'status' => OrderStatus::Cancelled->value,
        ])
            ->assertOk()
            ->assertJsonPath('data.status', OrderStatus::Cancelled->value);

        $this->assertSame(10, $med->fresh()->stock_quantity);
    }

    public function test_order_fails_when_stock_is_insufficient(): void
    {
        $med = Medication::factory()->create(['stock_quantity' => 1]);

        $this->postJson('/api/v1/orders', [
            'customer_name' => 'Julie Petit',
            'customer_phone' => '+33 6 99 88 77 66',
            'delivery_address' => '5 Rue Nationale',
            'delivery_city' => 'Lille',
            'payment_method' => PaymentMethod::MobileMoney->value,
            'items' => [
                ['medication_id' => $med->id, 'quantity' => 5],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['items.0.quantity']);

        $this->assertSame(1, $med->fresh()->stock_quantity);
    }

    public function test_order_sends_confirmation_email_when_email_provided(): void
    {
        Mail::fake();

        $med = Medication::factory()->create(['price' => 5.00, 'stock_quantity' => 10]);

        $this->postJson('/api/v1/orders', [
            'customer_name' => 'Bertrand Ona',
            'customer_phone' => '+33 6 12 34 56 78',
            'customer_email' => 'bertrandona@gmail.com',
            'delivery_address' => '10 Rue de la Santé',
            'delivery_city' => 'Paris',
            'payment_method' => PaymentMethod::Card->value,
            'items' => [
                ['medication_id' => $med->id, 'quantity' => 1],
            ],
        ])->assertCreated();

        Mail::assertSent(OrderConfirmationMail::class, function (OrderConfirmationMail $mail) {
            return $mail->hasTo('bertrandona@gmail.com');
        });
    }
}
