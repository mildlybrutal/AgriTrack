<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\LandParcelController;
use App\Http\Controllers\SchemeApplicationController;
use App\Http\Controllers\SchemeController;
use App\Http\Controllers\SchemeDocumentController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('dashboard')->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('farmers', FarmerController::class);
        Route::get('farmers/{farmer}/land-parcels/create', [LandParcelController::class, 'create'])->name('farmers.land-parcels.create');
        Route::post('farmers/{farmer}/land-parcels', [LandParcelController::class, 'store'])->name('farmers.land-parcels.store');
        Route::get('land-parcels/{landParcel}/edit', [LandParcelController::class, 'edit'])->name('land-parcels.edit');
        Route::put('land-parcels/{landParcel}', [LandParcelController::class, 'update'])->name('land-parcels.update');
        Route::delete('land-parcels/{landParcel}', [LandParcelController::class, 'destroy'])->name('land-parcels.destroy');

        Route::resource('schemes', SchemeController::class);
        Route::get('applications', [SchemeApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/create', [SchemeApplicationController::class, 'create'])->name('applications.create');
        Route::post('applications', [SchemeApplicationController::class, 'store'])->name('applications.store');
        Route::get('applications/{application}', [SchemeApplicationController::class, 'show'])->name('applications.show');
        Route::put('applications/{application}/status', [SchemeApplicationController::class, 'updateStatus'])->name('applications.status.update');
        Route::delete('applications/{application}', [SchemeApplicationController::class, 'destroy'])->name('applications.destroy');
        Route::post('applications/{application}/documents', [SchemeDocumentController::class, 'store'])->name('applications.documents.store');
        Route::delete('documents/{document}', [SchemeDocumentController::class, 'destroy'])->name('documents.destroy');
    });
});

require __DIR__.'/settings.php';
