<?php

namespace App\Http\Controllers;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Requests\StoreMedicationRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateMedicationRequest;
use App\Models\Delivery;
use App\Models\Medication;
use App\Models\Order;
use App\Models\Prescription;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediExpressController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $statusFilter = $request->string('status')->toString();

        $medications = Medication::query()
            ->active()
            ->search($search)
            ->orderBy('name')
            ->get();

        $orders = Order::query()
            ->with(['items', 'delivery'])
            ->byStatus($statusFilter)
            ->latest('ordered_at')
            ->get();

        $deliveries = Delivery::query()
            ->with('order')
            ->latest()
            ->get();

        $couriers = User::query()->where('role', 'courier')->orderBy('name')->get();
        $prescriptions = Prescription::query()->latest()->get();

        $stats = [
            'medications_count' => Medication::query()->active()->count(),
            'low_stock_count' => Medication::query()->active()->lowStock()->count(),
            'active_orders_count' => Order::query()->whereNotIn('status', [OrderStatus::Delivered->value, OrderStatus::Cancelled->value])->count(),
            'in_transit_count' => Delivery::query()->whereIn('status', [DeliveryStatus::PickedUp->value, DeliveryStatus::InTransit->value])->count(),
            'revenue_today' => (float) Order::query()->whereNot('status', OrderStatus::Cancelled->value)->sum('total_amount'),
        ];

        return view('medi-express.index', [
            'medications' => $medications,
            'orders' => $orders,
            'deliveries' => $deliveries,
            'couriers' => $couriers,
            'prescriptions' => $prescriptions,
            'stats' => $stats,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'orderStatuses' => OrderStatus::cases(),
            'deliveryStatuses' => DeliveryStatus::cases(),
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    public function storeMedication(StoreMedicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('medications', 'public');
        }

        $medication = Medication::query()->create($data);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Médicament « {$medication->name} » ajouté au catalogue.");
    }

    public function updateMedication(UpdateMedicationRequest $request, Medication $medication): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($medication->image_path) {
                Storage::disk('public')->delete($medication->image_path);
            }

            $data['image_path'] = $request->file('image')->store('medications', 'public');
        }

        $medication->update($data);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Médicament « {$medication->name} » modifié.");
    }

    public function updateMedicationStock(Request $request, Medication $medication): RedirectResponse
    {
        $validated = $request->validate([
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        $medication->update([
            'stock_quantity' => $validated['stock_quantity'],
        ]);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Stock de « {$medication->name} » mis à jour ({$medication->stock_quantity} unités).");
    }

    public function updateMedicationPrescription(Request $request, Medication $medication): RedirectResponse
    {
        $validated = $request->validate([
            'requires_prescription' => ['required', 'boolean'],
        ]);

        $medication->update([
            'requires_prescription' => (bool) $validated['requires_prescription'],
        ]);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Exigence d’ordonnance de « {$medication->name} » mise à jour.");
    }

    public function showPrescriptionFile(Prescription $prescription): StreamedResponse
    {
        abort_unless($prescription->file_path && Storage::disk('local')->exists($prescription->file_path), 404);

        return Storage::disk('local')->response($prescription->file_path, $prescription->original_filename, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function updatePrescription(Request $request, Prescription $prescription): RedirectResponse
    {
        $validated = $request->validate([
            'doctor_name' => ['nullable', 'string', 'max:150'],
            'prescribed_at' => ['nullable', 'date'],
            'medications_text' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,approved,rejected'],
            'prescription_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        $data = [
            'doctor_name' => $validated['doctor_name'] ?: null,
            'prescribed_at' => $validated['prescribed_at'] ?: null,
            'medications_text' => $validated['medications_text'] ?: null,
            'status' => $validated['status'],
        ];

        if ($request->hasFile('prescription_file')) {
            if ($prescription->file_path) {
                Storage::disk('local')->delete($prescription->file_path);
            }

            $file = $request->file('prescription_file');
            $data['file_path'] = $file->store('prescriptions', 'local');
            $data['original_filename'] = $file->getClientOriginalName();
        }

        $prescription->update($data);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', 'Ordonnance modifiée.');
    }

    public function destroyMedication(Medication $medication): RedirectResponse
    {
        $name = $medication->name;
        $medication->delete();

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Médicament « {$name} » supprimé du catalogue.");
    }

    public function storeOrder(StoreOrderRequest $request): RedirectResponse
    {
        $order = $this->orderService->createOrder($request->validated());

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Commande {$order->order_number} créée ({$order->total_amount} FCFA). Stock mis à jour.");
    }

    public function advanceOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $nextStatus = $validated['status'] instanceof OrderStatus
            ? $validated['status']
            : OrderStatus::from($validated['status']);

        if ($nextStatus === OrderStatus::Cancelled) {
            $this->orderService->cancelOrder($order);

            return redirect()
                ->route('medi-express.admin')
                ->with('success', "Commande {$order->order_number} annulée et stock restauré.");
        }

        if ($nextStatus !== $order->status && ! $order->status->canTransitionTo($nextStatus)) {
            return redirect()
                ->route('medi-express.admin')
                ->with('error', "Transition impossible de « {$order->status->label()} » vers « {$nextStatus->label()} ».");
        }

        $order->update(['status' => $nextStatus]);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Commande {$order->order_number} passée au statut « {$nextStatus->label()} ».");
    }

    public function updateOrderDetails(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'delivery_city' => ['required', 'string', 'max:120'],
            'delivery_notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
        ]);

        $order->update([
            ...$validated,
            'payment_method' => $validated['payment_method'] instanceof PaymentMethod
                ? $validated['payment_method']
                : PaymentMethod::from($validated['payment_method']),
            'payment_status' => $validated['payment_status'] instanceof PaymentStatus
                ? $validated['payment_status']
                : PaymentStatus::from($validated['payment_status']),
        ]);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Commande {$order->order_number} modifiée.");
    }

    public function destroyOrder(Order $order): RedirectResponse
    {
        $orderNumber = $order->order_number;

        if ($order->status !== OrderStatus::Delivered && $order->status !== OrderStatus::Cancelled
            && $order->status->canTransitionTo(OrderStatus::Cancelled)) {
            $this->orderService->cancelOrder($order);
        }

        $order->delete();

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Commande {$orderNumber} supprimée.");
    }

    public function assignDelivery(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'courier_id' => ['nullable', 'integer', 'exists:users,id'],
            'courier_name' => ['required_without:courier_id', 'nullable', 'string', 'max:120'],
            'courier_phone' => ['nullable', 'string', 'max:30'],
        ]);

        $courier = ! empty($validated['courier_id'])
            ? User::query()->whereKey($validated['courier_id'])->where('role', 'courier')->first()
            : null;

        if (! empty($validated['courier_id']) && ! $courier) {
            return redirect()
                ->route('medi-express.admin')
                ->with('error', 'Le destinataire sélectionné n’est pas un livreur.');
        }

        Delivery::query()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'courier_id' => $courier?->id,
                'courier_name' => $validated['courier_name'] ?? $courier?->name,
                'courier_phone' => $validated['courier_phone'] ?? $courier?->phone,
                'status' => DeliveryStatus::InTransit,
                'scheduled_at' => now()->addMinutes(45),
                'picked_up_at' => now(),
            ]
        );

        if (in_array($order->status, [OrderStatus::Pending, OrderStatus::Confirmed, OrderStatus::Preparing], true)) {
            $order->update(['status' => OrderStatus::OutForDelivery]);
        }

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Livreur assigné à la commande {$order->order_number}.");
    }

    public function updateDeliveryStatus(Request $request, Delivery $delivery): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(DeliveryStatus::class)],
        ]);

        $nextStatus = $validated['status'] instanceof DeliveryStatus
            ? $validated['status']
            : DeliveryStatus::from($validated['status']);
        $updates = ['status' => $nextStatus];

        if ($nextStatus === DeliveryStatus::InTransit) {
            $updates['picked_up_at'] = $delivery->picked_up_at ?? now();
            $delivery->order()->update(['status' => OrderStatus::OutForDelivery]);
        } elseif ($nextStatus === DeliveryStatus::Delivered) {
            $updates['picked_up_at'] = $delivery->picked_up_at ?? now();
            $updates['delivered_at'] = now();
            $delivery->order()->update(['status' => OrderStatus::Delivered]);
        }

        $delivery->update($updates);

        return redirect()
            ->route('medi-express.admin')
            ->with('success', "Livraison {$delivery->tracking_code} mise à jour (« {$nextStatus->label()} »).");
    }
}
