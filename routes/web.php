<?php

use App\Http\Controllers\MediExpressController;
use App\Http\Middleware\StaffMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin')->name('home');
Route::redirect('/dashboard', '/admin')->middleware('auth')->name('dashboard');

// Tableau de bord pharmacie uniquement.
Route::middleware(['auth', StaffMiddleware::class])->group(function (): void {
    Route::get('/admin', [MediExpressController::class, 'index'])->name('medi-express.admin');
    Route::post('/medications', [MediExpressController::class, 'storeMedication'])->name('medi-express.medications.store');
    Route::patch('/medications/{medication}', [MediExpressController::class, 'updateMedication'])->name('medi-express.medications.update');
    Route::patch('/medications/{medication}/stock', [MediExpressController::class, 'updateMedicationStock'])->name('medi-express.medications.stock');
    Route::patch('/medications/{medication}/prescription', [MediExpressController::class, 'updateMedicationPrescription'])->name('medi-express.medications.prescription');
    Route::delete('/medications/{medication}', [MediExpressController::class, 'destroyMedication'])->name('medi-express.medications.destroy');
    Route::get('/prescriptions/{prescription}/file', [MediExpressController::class, 'showPrescriptionFile'])->name('medi-express.prescriptions.file');
    Route::patch('/prescriptions/{prescription}', [MediExpressController::class, 'updatePrescription'])->name('medi-express.prescriptions.update');
    Route::post('/orders', [MediExpressController::class, 'storeOrder'])->name('medi-express.orders.store');
    Route::patch('/orders/{order}/details', [MediExpressController::class, 'updateOrderDetails'])->name('medi-express.orders.details');
    Route::patch('/orders/{order}/status', [MediExpressController::class, 'advanceOrderStatus'])->name('medi-express.orders.status');
    Route::delete('/orders/{order}', [MediExpressController::class, 'destroyOrder'])->name('medi-express.orders.destroy');
    Route::post('/orders/{order}/delivery', [MediExpressController::class, 'assignDelivery'])->name('medi-express.orders.delivery');
    Route::patch('/deliveries/{delivery}/status', [MediExpressController::class, 'updateDeliveryStatus'])->name('medi-express.deliveries.status');
});

require __DIR__.'/auth.php';
