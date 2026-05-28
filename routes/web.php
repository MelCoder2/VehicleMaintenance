<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminServiceTypeController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Vehicles
    Route::resource('vehicles', VehicleController::class);

    // Maintenance records
    Route::resource('maintenance', MaintenanceRecordController::class)
        ->except(['index', 'show']);

    Route::patch('maintenance/{maintenance}/complete', [MaintenanceRecordController::class, 'complete'])
        ->name('maintenance.complete');

    Route::patch('maintenance/{maintenance}/in-progress', [MaintenanceRecordController::class, 'inProgress'])
    ->name('maintenance.inProgress');

    // Payments (owner-facing)
    Route::get('maintenance/{maintenance}/pay',  [PaymentController::class, 'show'])->name('payments.show');
    Route::post('maintenance/{maintenance}/pay', [PaymentController::class, 'pay'])->name('payments.pay');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');

    Route::resource('service-types', AdminServiceTypeController::class);

    // REMOVED: duplicate payments.pay route (PaymentController already handles admin internally)
    Route::post('maintenance/{maintenance}/unpay', [PaymentController::class, 'unpay'])->name('payments.unpay');
    Route::post('maintenance/{maintenance}/waive', [PaymentController::class, 'waive'])->name('payments.waive');
});

require __DIR__.'/auth.php';