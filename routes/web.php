<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangayController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CleanTrackApiController;

// Public Citizen Portal (Open to all Valencia City residents)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Role-Based Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Strict Role-Isolated Staff Portals (Each role must sign in with its own account)
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('role:cenro_admin')
    ->name('admin.dashboard');

Route::get('/barangay', [BarangayController::class, 'index'])
    ->middleware('role:barangay_lgu')
    ->name('barangay.portal');

Route::get('/driver', [DriverController::class, 'index'])
    ->middleware('role:driver')
    ->name('driver.console');

// Session-Authenticated Staff JSON APIs (protected by role middleware)
Route::prefix('api')->group(function () {
    // Complaints
    Route::patch('/complaints/{code}', [CleanTrackApiController::class, 'updateComplaint'])
        ->middleware('role:cenro_admin,barangay_lgu,driver');

    // Truck GPS Telemetry
    Route::post('/trucks/{code}/telemetry', [CleanTrackApiController::class, 'updateTruckTelemetry'])
        ->middleware('role:driver,cenro_admin');

    // Barangay MRF Hauling Requests
    Route::post('/haul-requests', [CleanTrackApiController::class, 'storeHaulRequest'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::patch('/haul-requests/{code}', [CleanTrackApiController::class, 'updateHaulRequest'])
        ->middleware('role:cenro_admin,driver');
    Route::delete('/haul-requests', [CleanTrackApiController::class, 'clearHaulRequests'])
        ->middleware('role:cenro_admin');

    // Driver Road Hazards
    Route::post('/hazards', [CleanTrackApiController::class, 'storeHazard'])
        ->middleware('role:driver,cenro_admin');
    Route::delete('/hazards', [CleanTrackApiController::class, 'clearHazards'])
        ->middleware('role:cenro_admin');

    // Lurugan Landfill Weighbridge
    Route::post('/weighbridge', [CleanTrackApiController::class, 'storeWeighbridge'])
        ->middleware('role:cenro_admin');

    // Public Advisories (Batch 2)
    Route::post('/advisories', [CleanTrackApiController::class, 'storeAdvisory'])
        ->middleware('role:cenro_admin');
    Route::delete('/advisories/{id}', [CleanTrackApiController::class, 'dismissAdvisory'])
        ->middleware('role:cenro_admin');

    // Real 2-Way Radio Dispatch Chat (CENRO Admin, Barangay LGU & Driver)
    Route::post('/radio', [CleanTrackApiController::class, 'storeRadioMessage'])
        ->middleware('role:cenro_admin,barangay_lgu,driver');

    // RA 9003 Violations (Batch 3)
    Route::post('/violations', [CleanTrackApiController::class, 'storeViolation'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::patch('/violations/{code}', [CleanTrackApiController::class, 'updateViolation'])
        ->middleware('role:cenro_admin,barangay_lgu');

    // Driver Route Stop Persistence (Batch 3)
    Route::patch('/route-stops/{truckCode}/{stopKey}', [CleanTrackApiController::class, 'updateRouteStop'])
        ->middleware('role:driver,cenro_admin');
    Route::post('/route-stops/{truckCode}/reset', [CleanTrackApiController::class, 'resetRouteStops'])
        ->middleware('role:driver,cenro_admin');

    // Barangay Purok-by-Day Schedule Management
    Route::post('/puroks', [CleanTrackApiController::class, 'storePurok'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::patch('/puroks/{id}', [CleanTrackApiController::class, 'updatePurok'])
        ->middleware('role:barangay_lgu,cenro_admin,driver');
    Route::delete('/puroks/{id}', [CleanTrackApiController::class, 'destroyPurok'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::post('/puroks/{barangaySlug}/reset-today', [CleanTrackApiController::class, 'resetBarangayPuroks'])
        ->middleware('role:driver,barangay_lgu,cenro_admin');

    // Staff User Account Management (Batch 3 - CENRO Admin only)
    Route::get('/users', [CleanTrackApiController::class, 'listUsers'])
        ->middleware('role:cenro_admin');
    Route::post('/users', [CleanTrackApiController::class, 'storeUser'])
        ->middleware('role:cenro_admin');
    Route::delete('/users/{id}', [CleanTrackApiController::class, 'destroyUser'])
        ->middleware('role:cenro_admin');
});
