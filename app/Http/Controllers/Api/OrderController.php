<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Order::query()
            ->with(['items', 'delivery'])
            ->byStatus($request->input('status'))
            ->when($request->filled('search'), function ($q) use ($request): void {
                $like = '%'.trim($request->string('search')->toString()).'%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('order_number', 'like', $like)
                        ->orWhere('customer_name', 'like', $like)
                        ->orWhere('customer_phone', 'like', $like);
                });
            })
            ->latest('ordered_at');

        return OrderResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->createOrder($request->validated());

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Order $order): OrderResource
    {
        return new OrderResource($order->load(['items', 'delivery']));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): OrderResource
    {
        $nextStatus = OrderStatus::from($request->validated('status'));

        if ($nextStatus === OrderStatus::Cancelled) {
            return new OrderResource($this->orderService->cancelOrder($order));
        }

        if ($nextStatus !== $order->status && ! $order->status->canTransitionTo($nextStatus)) {
            throw ValidationException::withMessages([
                'status' => "Transition impossible de « {$order->status->label()} » vers « {$nextStatus->label()} ».",
            ]);
        }

        $payload = ['status' => $nextStatus];

        if ($request->filled('payment_status')) {
            $payload['payment_status'] = $request->validated('payment_status');
        }

        $order->update($payload);

        return new OrderResource($order->fresh(['items', 'delivery']));
    }

    public function destroy(Order $order): Response
    {
        if ($order->status !== OrderStatus::Cancelled && $order->status->canTransitionTo(OrderStatus::Cancelled)) {
            $this->orderService->cancelOrder($order);
        }

        $order->delete();

        return response()->noContent();
    }
}
