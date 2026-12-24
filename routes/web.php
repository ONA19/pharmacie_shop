<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\MediExpressController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorefrontController;
use App\Http\Middleware\StaffMiddleware;
use Illuminate\Support\Facades\Route;

// Boutique publique
Route::get('/', [StorefrontController::class, 'index'])->name('storefront.index');
Route::post('/checkout', [StorefrontController::class, 'checkout'])->name('storefront.checkout');
Route::post('/ordonnances', [StorefrontController::class, 'storePrescription'])->name('storefront.prescriptions.store');
Route::post('/don-de-sang', [StorefrontController::class, 'storeDonor'])->name('storefront.donors.store');
Route::get('/commande/{orderNumber}', [StorefrontController::class, 'confirmation'])->name('storefront.confirmation');
Route::get('/suivi', [StorefrontController::class, 'track'])->name('storefront.track');

// Espaces privés: auth vérifie la session, verified vérifie aussi email_verified_at.
Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::view('/mes-cours', 'cours.index')->name('cours.index');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/compte', [AccountController::class, 'show'])->name('account.show');
    Route::patch('/compte', [AccountController::class, 'update'])->name('account.update');
    Route::patch('/compte/photo', [AccountController::class, 'updatePhoto'])->name('account.photo');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Espace Pharmacie (administration protégée)
Route::middleware(['auth', StaffMiddleware::class])->group(function (): void {
    Route::get('/admin', [MediExpressController::class, 'index'])->name('medi-express.admin');
    Route::post('/medications', [MediExpressController::class, 'storeMedication'])->name('medi-express.medications.store');
    Route::patch('/medications/{medication}', [MediExpressController::class, 'updateMedication'])->name('medi-express.medications.update');
    Route::patch('/medications/{medication}/stock', [MediExpressController::class, 'updateMedicationStock'])->name('medi-express.medications.stock');
    Route::patch('/medications/{medication}/prescription', [MediExpressController::class, 'updateMedicationPrescription'])->name('medi-express.medications.prescription');
    Route::delete('/medications/{medication}', [MediExpressController::class, 'destroyMedication'])->name('medi-express.medications.destroy');
    Route::post('/orders', [MediExpressController::class, 'storeOrder'])->name('medi-express.orders.store');
    Route::patch('/orders/{order}/details', [MediExpressController::class, 'updateOrderDetails'])->name('medi-express.orders.details');
    Route::patch('/orders/{order}/status', [MediExpressController::class, 'advanceOrderStatus'])->name('medi-express.orders.status');
    Route::delete('/orders/{order}', [MediExpressController::class, 'destroyOrder'])->name('medi-express.orders.destroy');
    Route::post('/orders/{order}/delivery', [MediExpressController::class, 'assignDelivery'])->name('medi-express.orders.delivery');
    Route::patch('/deliveries/{delivery}/status', [MediExpressController::class, 'updateDeliveryStatus'])->name('medi-express.deliveries.status');
});

require __DIR__.'/auth.php';
