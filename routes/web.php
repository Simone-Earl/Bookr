<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Protect all these routes so only logged-in users can access them
Route::middleware('auth')->group(function () {
    // 1. Our Custom Booking Routes
    Route::get('/dashboard', [AppointmentController::class, 'index'])->name('dashboard');
    Route::get('/book', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/book', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}/extend', [AppointmentController::class, 'showExtendForm'])->name('appointments.extend.form');
    Route::patch('/appointments/{appointment}/extend', [AppointmentController::class, 'extend'])->name('appointments.extend');

    // 2. Breeze Profile Routes (This fixes your error!)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Delete an appointment
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // --- ADMIN ONLY ROUTES ---
    Route::middleware([\App\Http\Middleware\IsAdmin::class])->group(function () {
        // View all appointments
        Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
        
        // Mark appointment as completed
        Route::patch('/admin/appointments/{appointment}/complete', [\App\Http\Controllers\AdminController::class, 'complete'])->name('admin.appointments.complete');
        
        // Cancel/Delete appointment
        Route::delete('/admin/appointments/{appointment}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.appointments.destroy');
    });

    Route::get('/calendar', [App\Http\Controllers\AppointmentController::class, 'calendar'])->name('calendar');
});

require __DIR__.'/auth.php';