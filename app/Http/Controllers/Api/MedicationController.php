<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicationRequest;
use App\Http\Requests\UpdateMedicationRequest;
use App\Http\Resources\MedicationResource;
use App\Models\Medication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class MedicationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Medication::query()
            ->search($request->string('search')->toString())
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')->toString()))
            ->when($request->has('requires_prescription'), fn ($q) => $q->where('requires_prescription', $request->boolean('requires_prescription')))
            ->when($request->boolean('in_stock'), fn ($q) => $q->inStock())
            ->when($request->boolean('low_stock'), fn ($q) => $q->lowStock())
            ->when(! $request->boolean('include_inactive'), fn ($q) => $q->active())
            ->orderBy('name');

        return MedicationResource::collection($query->paginate($request->integer('per_page', 15)));
    }

    public function store(StoreMedicationRequest $request): JsonResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('medications', 'public');
        }

        $medication = Medication::query()->create($data);

        return (new MedicationResource($medication))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Medication $medication): MedicationResource
    {
        return new MedicationResource($medication);
    }

    public function update(UpdateMedicationRequest $request, Medication $medication): MedicationResource
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('medications', 'public');
        }

        $medication->update($data);

        return new MedicationResource($medication->fresh());
    }

    public function destroy(Medication $medication): Response
    {
        $medication->delete();

        return response()->noContent();
    }
}
