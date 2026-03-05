<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FuelServiceController; // Tambahkan ini
use App\Exports\AppLogExport; // Tambahkan ini
use Maatwebsite\Excel\Facades\Excel; // Tambahkan ini
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // 1. DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. PROFILE (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 3. MANAJEMEN KENDARAAN
    Route::resource('vehicles', VehicleController::class);

    // 4. FITUR BOOKING (Urutan SANGAT Penting)
    // Export harus di atas Resource
    Route::get('/bookings/export', [BookingController::class, 'export'])->name('bookings.export');

    // Rute Approval
    Route::post('/bookings/{id}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{id}/reject', [BookingController::class, 'reject'])->name('bookings.reject');

    // Resource Booking (Mencakup index, create, store, dll)
    Route::resource('bookings', BookingController::class);

    // 5. MONITORING (BBM & SERVICE)
    Route::get('/monitoring', [FuelServiceController::class, 'index'])->name('monitoring.index');
    Route::post('/monitoring/fuel', [FuelServiceController::class, 'storeFuel'])->name('monitoring.fuel.store');
    Route::post('/monitoring/service', [FuelServiceController::class, 'storeService'])->name('monitoring.service.store');

    // 6. SYSTEM LOGS
    // Tambahkan Route Export Logs di sini agar tombol di View berfungsi
    Route::get('/logs/export', function () {
        return Excel::download(new AppLogExport, 'system-logs-' . date('Y-m-d') . '.xlsx');
    })->name('logs.export');

    Route::get('/logs', function () {
        return view('logs.index', ['logs' => \App\Models\AppLog::with('user')->latest()->get()]);
    })->name('logs.index');
});

require __DIR__ . '/auth.php';
