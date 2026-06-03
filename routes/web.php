<?php

use App\Models\Vehicle;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $vehicles = Vehicle::with('category')->latest()->get();
    return view('welcome', compact('vehicles'));
});

Route::get('/vehicle/{vehicle}', function (Vehicle $vehicle) {
    return view('vehicle.show', compact('vehicle'));
})->name('vehicle.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('notifications', App\Livewire\NotificationManager::class)->name('notifications');

    // Routes réservées aux Admins
    Route::middleware(['admin'])->group(function () {
        Route::get('vehicles', App\Livewire\VehicleManager::class)->name('vehicles');
        Route::get('rentals', App\Livewire\RentalManager::class)->name('rentals');
        Route::get('sales', App\Livewire\SaleManager::class)->name('sales');
        Route::get('maintenance', App\Livewire\MaintenanceManager::class)->name('maintenance');
        Route::get('payments', App\Livewire\PaymentManager::class)->name('payments');
        Route::get('settings', App\Livewire\SettingsManager::class)->name('settings');
    });

    Route::get('rentals/{rental}/contract', [App\Http\Controllers\RentalContractController::class, 'download'])->name('rentals.contract');
    Route::get('payments/{payment}/receipt', [App\Http\Controllers\PaymentReceiptController::class, 'download'])->name('payments.receipt');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
