<?php

use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\MyBookingController;
use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::middleware('telegram.webapp')->group(function () {
    Route::get('/availability', AvailabilityController::class);
    Route::get('/my-bookings', MyBookingController::class);
    Route::get('/portfolio', [PortfolioController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
});
