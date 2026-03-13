<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PricingController;

// Halaman utama — redirect ke daftar lapangan
Route::get('/', function () {
    return redirect('/courts');
});

// Route Lapangan
Route::get('/courts', [CourtController::class, 'index']);
Route::get('/courts/{id}', [CourtController::class, 'show']);

// Route Booking
Route::get('/bookings', [BookingController::class, 'index']);
Route::get('/bookings/create', [BookingController::class, 'create']);

// Route Harga Sewa
Route::get('/pricings', [PricingController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
