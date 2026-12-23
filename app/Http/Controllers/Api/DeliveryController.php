<?php

namespace App\Http\Controllers\Api;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeliveryRequest;
use App\Http\Requests\UpdateDeliveryStatusRequest;
use App\Http\Resources\DeliveryResource;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Delivery::query()
            ->with('order')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->latest();

        return DeliveryResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreDeliveryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $delivery = DB::transaction(function () use ($data): Delivery {
            $order = Order::query()->findOrFail($data['order_id']);

            if (! empty($data['courier_id'])) {
                $courier = User::query()->findOrFail($data['courier_id']);
                $data['courier_name'] = $data['courier_name'] ?? $courier->name;
                $data['courier_phone'] = $data['courier_phone'] ?? $courier->phone;
            }

            $delivery = Delivery::query()->create([
                'order_id' => $order->id,
                'courier_id' => $data['courier_id'] ?? null,
                'courier_name' => $data['courier_name'] ?? null,
                'courier_phone' => $data['courier_phone'] ?? null,
                'status' => $data['status'] ?? DeliveryStatus::Assigned,
                'scheduled_at' => $data['scheduled_at'] ?? now()->addHour(),
            ]);

            if (in_array($order->status, [OrderStatus::Pending, OrderStatus::Confirmed], true)) {
                $order->update(['status' => OrderStatus::Preparing]);
            }

            return $delivery->load('order');
        });

        return (new DeliveryResource($delivery))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Delivery $delivery): DeliveryResource
    {
        return new DeliveryResource($delivery->load('order'));
    }

    public function updateStatus(UpdateDeliveryStatusRequest $request, Delivery $delivery): DeliveryResource
    {
        $data = $request->validated();
        $nextStatus = DeliveryStatus::from($data['status']);

        DB::transaction(function () use ($delivery, $data, $nextStatus): void {
            $updates = [
                'status' => $nextStatus,
                'recipient_name' => $data['recipient_name'] ?? $delivery->recipient_name,
                'failure_reason' => $data['failure_reason'] ?? $delivery->failure_reason,
                'delivery_proof_notes' => $data['delivery_proof_notes'] ?? $delivery->delivery_proof_notes,
                'latitude' => $data['latitude'] ?? $delivery->latitude,
                'longitude' => $data['longitude'] ?? $delivery->longitude,
            ];

            if ($nextStatus === DeliveryStatus::PickedUp && $delivery->picked_up_at === null) {
                $updates['picked_up_at'] = now();
            }

            if ($nextStatus === DeliveryStatus::InTransit) {
                $updates['picked_up_at'] ??= now();
                $delivery->order()->update(['status' => OrderStatus::OutForDelivery]);
            }

            if ($nextStatus === DeliveryStatus::Delivered) {
                $updates['picked_up_at'] ??= now();
                $updates['delivered_at'] = now();
                $delivery->order()->update(['status' => OrderStatus::Delivered]);
            }

            $delivery->update($updates);
        });

        return new DeliveryResource($delivery->fresh('order'));
    }
}
