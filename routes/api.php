<?php

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\MedicationController;
use App\Http\Controllers\Api\OrderController;
use App\Models\Delivery;
use App\Models\Medication;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('summary', function () {
        return response()->json([
            'service' => 'Medi Express API',
            'version' => '1.0',
            'stats' => [
                'medications_total' => Medication::query()->count(),
                'medications_low_stock' => Medication::query()->lowStock()->count(),
                'orders_total' => Order::query()->count(),
                'orders_pending' => Order::query()->where('status', OrderStatus::Pending->value)->count(),
                'deliveries_in_transit' => Delivery::query()->where('status', DeliveryStatus::InTransit->value)->count(),
            ],
        ]);
    })->name('summary');

    Route::apiResource('medications', MedicationController::class);

    Route::apiResource('orders', OrderController::class)->except(['update']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

    Route::apiResource('deliveries', DeliveryController::class)->only(['index', 'store', 'show']);
    Route::patch('deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.status');
});
