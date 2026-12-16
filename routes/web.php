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

// Strict Role-Isolated Staff Portals (Each role & barangay/driver must sign in with its own account)
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('role:cenro_admin')
    ->name('admin.dashboard');

// CENRO Admin 1-click drill-down into any of the 31 Dedicated Barangay Dashboards
Route::get('/admin/barangay/{slug}', [BarangayController::class, 'showForAdmin'])
    ->middleware('role:cenro_admin')
    ->name('admin.barangay.show');

Route::get('/barangay', [BarangayController::class, 'index'])
    ->middleware('role:barangay_lgu')
    ->name('barangay.portal');

Route::get('/driver', [DriverController::class, 'index'])
    ->middleware('role:driver')
    ->name('driver.console');

// Session-Aware JSON APIs (Public /api/state scopes private reports strictly by signed-in role & Barangay)
Route::prefix('api')->group(function () {
    Route::get('/state', [CleanTrackApiController::class, 'state']);

    // Self-service Change Password for all signed-in accounts
    Route::post('/account/password', [CleanTrackApiController::class, 'changeOwnPassword'])
        ->middleware('role:cenro_admin,barangay_lgu,driver');

    // In-App Forgot Password Request (Guest/Login Page) -> CENRO Admin Reset Queue
    Route::post('/password-reset-requests', [CleanTrackApiController::class, 'storePasswordResetRequest'])
        ->middleware('throttle:10,1');
    Route::post('/password-reset-requests/{id}/resolve', [CleanTrackApiController::class, 'resolvePasswordResetRequest'])
        ->middleware('role:cenro_admin');
    Route::delete('/password-reset-requests/{id}', [CleanTrackApiController::class, 'dismissPasswordResetRequest'])
        ->middleware('role:cenro_admin');

    // Complaints
    Route::patch('/complaints/{code}', [CleanTrackApiController::class, 'updateComplaint'])
        ->middleware('role:cenro_admin,barangay_lgu,driver');

    // Truck GPS Telemetry & Driver Shift Time-In / Time-Out
    Route::post('/trucks/{code}/telemetry', [CleanTrackApiController::class, 'updateTruckTelemetry'])
        ->middleware('role:driver,cenro_admin');
    Route::post('/driver-shifts/start', [CleanTrackApiController::class, 'startDriverShift'])
        ->middleware('role:driver,cenro_admin');
    Route::post('/driver-shifts/end', [CleanTrackApiController::class, 'endDriverShift'])
        ->middleware('role:driver,cenro_admin');

    // Barangay Special Pickup / Dispatch Requests
    Route::post('/haul-requests', [CleanTrackApiController::class, 'storeHaulRequest'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::patch('/haul-requests/{code}', [CleanTrackApiController::class, 'updateHaulRequest'])
        ->middleware('role:cenro_admin,driver');
    Route::delete('/haul-requests', [CleanTrackApiController::class, 'clearHaulRequests'])
        ->middleware('role:cenro_admin');

    // Driver Road Hazards (Driver can report & resolve own; Barangay can clear own; CENRO can clear any)
    Route::post('/hazards', [CleanTrackApiController::class, 'storeHazard'])
        ->middleware('role:driver,cenro_admin');
    Route::delete('/hazards', [CleanTrackApiController::class, 'clearHazards'])
        ->middleware('role:cenro_admin,barangay_lgu,driver');

    // Barobo Sanitary Landfill Real Disposal Trips (Purok 4, Brgy. Barobo)
    Route::post('/disposal-trips', [CleanTrackApiController::class, 'storeDisposalTrip'])
        ->middleware('role:driver,cenro_admin');

    // Legacy Weighbridge endpoint kept for backwards safety
    Route::post('/weighbridge', [CleanTrackApiController::class, 'storeWeighbridge'])
        ->middleware('role:cenro_admin');

    // Public Citywide & Barangay-Specific Advisories
    Route::post('/advisories', [CleanTrackApiController::class, 'storeAdvisory'])
        ->middleware('role:cenro_admin,barangay_lgu');
    Route::delete('/advisories/{id}', [CleanTrackApiController::class, 'dismissAdvisory'])
        ->middleware('role:cenro_admin,barangay_lgu');

    // Real 2-Way Radio Dispatch Chat (CENRO Admin, Barangay LGU & Driver)
    Route::post('/radio', [CleanTrackApiController::class, 'storeRadioMessage'])
        ->middleware('role:cenro_admin,barangay_lgu,driver');

    // RA 9003 Violations
    Route::post('/violations', [CleanTrackApiController::class, 'storeViolation'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::patch('/violations/{code}', [CleanTrackApiController::class, 'updateViolation'])
        ->middleware('role:cenro_admin,barangay_lgu');

    // Barangay Purok-by-Day Schedule Management
    Route::post('/puroks', [CleanTrackApiController::class, 'storePurok'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::patch('/puroks/{id}', [CleanTrackApiController::class, 'updatePurok'])
        ->middleware('role:barangay_lgu,cenro_admin,driver');
    Route::delete('/puroks/{id}', [CleanTrackApiController::class, 'destroyPurok'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::post('/puroks/{barangaySlug}/reset-today', [CleanTrackApiController::class, 'resetBarangayPuroks'])
        ->middleware('role:driver,barangay_lgu,cenro_admin');

    // Persistent Barangay Collection Crew / Eco-Aides
    Route::get('/crew', [CleanTrackApiController::class, 'listCrew'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::post('/crew', [CleanTrackApiController::class, 'storeCrew'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::patch('/crew/{id}', [CleanTrackApiController::class, 'updateCrew'])
        ->middleware('role:barangay_lgu,cenro_admin');
    Route::delete('/crew/{id}', [CleanTrackApiController::class, 'destroyCrew'])
        ->middleware('role:barangay_lgu,cenro_admin');

    // Staff Account Management (CENRO Admin: full CRUD; Barangay LGU: list, register own drivers, & update duty days only)
    Route::get('/users', [CleanTrackApiController::class, 'listUsers'])
        ->middleware('role:cenro_admin,barangay_lgu');
    Route::post('/users', [CleanTrackApiController::class, 'storeUser'])
        ->middleware('role:cenro_admin,barangay_lgu');
    Route::patch('/users/{id}', [CleanTrackApiController::class, 'updateUser'])
        ->middleware('role:cenro_admin,barangay_lgu');
    Route::delete('/users/{id}', [CleanTrackApiController::class, 'destroyUser'])
        ->middleware('role:cenro_admin');
});
