<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

// =====================================================================
// PUBLIC ROUTES
// =====================================================================

// Landing page (Accessible to guests and logged-in users)
Route::get('/', function () {
    return view('welcome');
});

// =====================================================================
// AUTHENTICATED USER ROUTES
// =====================================================================
// Middleware 'auth': Only logged-in users can access everything inside this group
Route::middleware('auth')->group(function () {
    
    // --- 1. User Dashboard ---
    // Displays the table of the logged-in user's own appointments
    Route::get('/dashboard', [AppointmentController::class, 'index'])->name('dashboard');

    // --- 2. Booking System ---
    // Renders the form to book a new appointment
    Route::get('/book', [AppointmentController::class, 'create'])->name('appointments.create');
    // Processes the booking form submission and saves it to the database
    Route::post('/book', [AppointmentController::class, 'store'])->name('appointments.store');

    // --- 3. Appointment Modifications ---
    // Renders the form to extend an existing appointment's end time
    Route::get('/appointments/{appointment}/extend', [AppointmentController::class, 'showExtendForm'])->name('appointments.extend.form');
    // Processes the form submission to update the appointment's new end time
    Route::patch('/appointments/{appointment}/extend', [AppointmentController::class, 'extend'])->name('appointments.extend');
    // Allows the user to cancel (delete) their own appointment
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // --- 4. Visual Calendar ---
    // Displays the FullCalendar interface populated with the user's events
    Route::get('/calendar', [AppointmentController::class, 'calendar'])->name('calendar');

    // --- 5. Breeze Profile Routes ---
    // Standard routes for managing user account settings (Name, Email, Password)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // =====================================================================
    // ADMINISTRATOR ROUTES
    // =====================================================================
    // Middleware 'IsAdmin': Requires the user to have the 'is_admin' flag set to true
    Route::middleware([\App\Http\Middleware\IsAdmin::class])->group(function () {
        
        // Displays the global table of all user appointments with search and filters
        Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
        
        // Allows an admin to change an appointment's status to "completed"
        Route::patch('/admin/appointments/{appointment}/complete', [\App\Http\Controllers\AdminController::class, 'complete'])->name('admin.appointments.complete');
        
        // Allows an admin to forcefully cancel (delete) any user's appointment
        Route::delete('/admin/appointments/{appointment}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.appointments.destroy');
    });

});

// =====================================================================
// AUTHENTICATION ROUTES
// =====================================================================
// Pulls in all the login, register, and password reset routes provided by Laravel Breeze
require __DIR__.'/auth.php';