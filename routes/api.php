<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CleanTrackApiController;

// Public Citizen APIs (no login required; spam-protected on complaint submission)
Route::get('/state', [CleanTrackApiController::class, 'state']);
Route::get('/puroks', [CleanTrackApiController::class, 'listPuroks']);
Route::post('/complaints', [CleanTrackApiController::class, 'storeComplaint'])
    ->middleware('throttle:15,1');
Route::get('/complaints/{code}', [CleanTrackApiController::class, 'showComplaint']);
