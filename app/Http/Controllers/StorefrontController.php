<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\StoreOrderRequest;
use App\Models\BloodDonor;
use App\Models\Delivery;
use App\Models\Medication;
use App\Models\Order;
use App\Models\Pharmacy;
use App\Models\Prescription;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $medications = Medication::query()
            ->active()
            ->search($search)
            ->orderByDesc('stock_quantity')
            ->orderBy('name')
            ->get();

        $pharmacies = Pharmacy::query()->orderBy('distance_label')->get();
        $donors = BloodDonor::query()->latest()->get();
        $prescriptions = Prescription::query()->latest()->take(6)->get();

        return view('storefront.index', [
            'medications' => $medications,
            'pharmacies' => $pharmacies,
            'donors' => $donors,
            'prescriptions' => $prescriptions,
            'search' => $search,
            'paymentMethods' => PaymentMethod::cases(),
            'deliveryFee' => OrderService::DEFAULT_DELIVERY_FEE,
        ]);
    }

    public function checkout(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->user()?->isCustomer()) {
            $validated['user_id'] = $request->user()->id;
        }

        $order = $this->orderService->createOrder($validated);

        return redirect()
            ->route('storefront.confirmation', $order->order_number)
            ->with('success', "Merci ! Votre commande {$order->order_number} a bien été enregistrée.");
    }

    public function storePrescription(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'doctor_name' => ['nullable', 'string', 'max:150'],
            'prescribed_at' => ['nullable', 'date'],
            'medications_text' => ['nullable', 'string', 'max:2000'],
            'prescription_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        if (empty($validated['medications_text']) && ! $request->hasFile('prescription_file')) {
            return redirect()
                ->route('storefront.index')
                ->with('error', 'Veuillez joindre un fichier ou renseigner les médicaments prescrits.');
        }

        $filePath = null;
        $originalFilename = null;

        if ($request->hasFile('prescription_file')) {
            $file = $request->file('prescription_file');
            $originalFilename = $file->getClientOriginalName();
            $filePath = $file->store('prescriptions', 'public');
        }

        Prescription::query()->create([
            'doctor_name' => $validated['doctor_name'] ?? null,
            'prescribed_at' => $validated['prescribed_at'] ?? now()->toDateString(),
            'medications_text' => $validated['medications_text'] ?? null,
            'file_path' => $filePath,
            'original_filename' => $originalFilename,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('storefront.index')
            ->with('success', 'Ordonnance soumise avec succès ! Un pharmacien partenaire va la valider.');
    }

    public function storeDonor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'blood_type' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'phone' => ['required', 'string', 'max:30'],
            'zone' => ['required', 'string', 'max:100'],
            'availability' => ['required', 'string', 'max:80'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Veuillez accepter les conditions pour vous inscrire comme donneur.',
        ]);

        $donor = BloodDonor::query()->create([
            'name' => $validated['name'],
            'blood_type' => $validated['blood_type'],
            'phone' => $validated['phone'],
            'zone' => $validated['zone'],
            'availability' => $validated['availability'],
            'is_available' => true,
        ]);

        return redirect()
            ->route('storefront.index')
            ->with('success', "Merci {$donor->name} ! Vous êtes maintenant inscrit comme donneur ({$donor->blood_type}).");
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::query()
            ->with(['items', 'delivery'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('storefront.confirmation', [
            'order' => $order,
        ]);
    }

    public function track(Request $request): View
    {
        $code = trim($request->string('code')->toString());
        $order = null;
        $notFound = false;

        if ($code !== '') {
            $order = Order::query()
                ->with(['items', 'delivery'])
                ->where('order_number', $code)
                ->first();

            if (! $order) {
                $delivery = Delivery::query()
                    ->with(['order.items', 'order.delivery'])
                    ->where('tracking_code', $code)
                    ->first();

                $order = $delivery?->order;
            }

            $notFound = $order === null;
        }

        return view('storefront.track', [
            'code' => $code,
            'order' => $order,
            'notFound' => $notFound,
        ]);
    }
}
