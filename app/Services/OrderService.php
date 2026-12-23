<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\OrderConfirmationMail;
use App\Models\Medication;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderService
{
    public const DEFAULT_DELIVERY_FEE = 4.90;

    /**
     * Create an order atomically, verify and decrement medication stock.
     *
     * @param  array<string, mixed>  $data
     */
    public function createOrder(array $data): Order
    {
        $order = DB::transaction(function () use ($data): Order {
            $subtotal = 0.0;
            $requiresPrescription = false;
            $lineItems = [];

            foreach ($data['items'] as $index => $itemData) {
                /** @var Medication $medication */
                $medication = Medication::query()
                    ->lockForUpdate()
                    ->findOrFail($itemData['medication_id']);

                if (! $medication->is_active) {
                    throw ValidationException::withMessages([
                        "items.{$index}.medication_id" => "Le médicament {$medication->name} n'est plus disponible.",
                    ]);
                }

                $quantity = (int) $itemData['quantity'];

                if ($medication->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" => "Stock insuffisant pour {$medication->name} (disponible : {$medication->stock_quantity}).",
                    ]);
                }

                $unitPrice = (float) $medication->price;
                $lineTotal = round($unitPrice * $quantity, 2);
                $subtotal += $lineTotal;

                if ($medication->requires_prescription) {
                    $requiresPrescription = true;
                }

                $medication->decrement('stock_quantity', $quantity);

                $lineItems[] = [
                    'medication_id' => $medication->id,
                    'medication_name' => $medication->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $deliveryFee = isset($data['delivery_fee'])
                ? (float) $data['delivery_fee']
                : self::DEFAULT_DELIVERY_FEE;

            $order = Order::query()->create([
                'user_id' => $data['user_id'] ?? null,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'delivery_address' => $data['delivery_address'],
                'delivery_city' => $data['delivery_city'],
                'delivery_notes' => $data['delivery_notes'] ?? null,
                'subtotal' => round($subtotal, 2),
                'delivery_fee' => round($deliveryFee, 2),
                'total_amount' => round($subtotal + $deliveryFee, 2),
                'status' => OrderStatus::Pending,
                'payment_method' => $data['payment_method'],
                'payment_status' => PaymentStatus::Pending,
                'requires_prescription_verification' => $requiresPrescription,
                'prescription_path' => $data['prescription_path'] ?? null,
                'ordered_at' => now(),
            ]);

            $order->items()->createMany($lineItems);

            return $order->load(['items', 'delivery']);
        });

        if (! empty($order->customer_email)) {
            $smtpMissingPassword = config('mail.default') === 'smtp'
                && empty(config('mail.mailers.smtp.password'));

            if (! $smtpMissingPassword) {
                try {
                    Mail::to($order->customer_email)->send(new OrderConfirmationMail($order));
                } catch (Throwable $e) {
                    Log::warning('Échec envoi e-mail de confirmation Medi Express', [
                        'order_number' => $order->order_number,
                        'email' => $order->customer_email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        return $order;
    }

    /**
     * Cancel an order and restore medication stock atomically.
     */
    public function cancelOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $order->loadMissing('items');

            if (! $order->status->canTransitionTo(OrderStatus::Cancelled)) {
                throw ValidationException::withMessages([
                    'status' => "La commande {$order->order_number} ne peut pas être annulée depuis le statut « {$order->status->label()} ».",
                ]);
            }

            foreach ($order->items as $item) {
                Medication::query()
                    ->whereKey($item->medication_id)
                    ->increment('stock_quantity', $item->quantity);
            }

            $order->update([
                'status' => OrderStatus::Cancelled,
                'payment_status' => $order->payment_status === PaymentStatus::Paid
                    ? PaymentStatus::Refunded
                    : $order->payment_status,
            ]);

            return $order->fresh(['items', 'delivery']);
        });
    }
}
