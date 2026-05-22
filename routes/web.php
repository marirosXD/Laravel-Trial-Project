<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\LandingController;

// Public routes (no authentication needed)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth routes (provided by Breeze)
require __DIR__.'/auth.php';

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('patients', PatientController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('appointments', AppointmentController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('inventory', InventoryController::class);
    
    // Custom transaction routes - ORDER MATTERS! Put these BEFORE the resource route
    Route::get('/transactions/create/{id}', [TransactionController::class, 'create'])->name('transactions.create');
    Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
    
    // Resource route for transactions
    Route::resource('transactions', TransactionController::class);
    
    // Custom appointment routes
    Route::get('/appointments/available-slots', [AppointmentController::class, 'getAvailableSlots'])->name('appointments.available-slots');
    Route::post('/appointments/{appointment}/add-inventory', [AppointmentController::class, 'addInventory'])->name('appointments.add-inventory');
    
    // Appointment status update routes
    Route::patch('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
    Route::patch('/appointments/{appointment}/start', [AppointmentController::class, 'start'])->name('appointments.start');
    Route::patch('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    
    // Custom inventory route
    Route::post('/inventory/{inventory}/restock', [InventoryController::class, 'restock'])->name('inventory.restock');
});

