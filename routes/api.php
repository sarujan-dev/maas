<?php

use App\Http\Controllers\Api\LocationController;
use Illuminate\Support\Facades\Route;

// Public - no auth needed
Route::get('/vendors/locations',        [LocationController::class, 'allVendors']);
Route::get('/vendor/{vendorId}/location',[LocationController::class, 'vendorLocation']);

// Protected - need sanctum token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/location/update',    [LocationController::class, 'update']);
    Route::post('/location/offline',   [LocationController::class, 'goOffline']);
    Route::post('/location/save-user', [LocationController::class, 'saveUserLocation']);
});

// Vendor rating
Route::get('/vendor/{vendorId}/rating', function ($vendorId) {
    $vendor = \App\Models\Vendor::findOrFail($vendorId);
    return response()->json([
        'rating' => $vendor->averageRating(),
        'total'  => $vendor->totalRatings(),
    ]);
});

// Vendor rating
Route::get('/vendor/{vendorId}/rating', function ($vendorId) {
    $vendor = \App\Models\Vendor::findOrFail($vendorId);
    return response()->json([
        'rating' => $vendor->averageRating(),
        'total'  => $vendor->totalRatings(),
    ]);
});
