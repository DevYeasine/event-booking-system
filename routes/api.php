<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // Auth Routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);


    Route::middleware('auth.admin')->get('/admin-test', function () {
        return response()->json(['message' => 'Admin access successful!']);
    });

    Route::middleware('auth.organizer')->get('/organizer-test', function () {
        return response()->json(['message' => 'Organizer access successful!']);
    });

    Route::middleware('auth.customer')->get('/customer-test', function () {
        return response()->json(['message' => 'Customer access successful!']);
    });

    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{id}', [EventController::class, 'show']);

    Route::middleware('auth.organizer')->group(function () {
        Route::post('/events', [EventController::class, 'store']);
        Route::put('/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);

        Route::post('/events/{event_id}/tickets', [TicketController::class, 'store']);
        Route::put('/tickets/{id}', [TicketController::class, 'update']);
        Route::delete('/tickets/{id}', [TicketController::class, 'destroy']);
    });

    Route::middleware(['auth.customer', 'prevent.double.booking'])->group(function () {
        Route::post('/tickets/{id}/bookings', [BookingController::class, 'store']);
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::put('/bookings/{id}/cancel', [BookingController::class, 'update']);
        
        Route::post('/bookings/{id}/payment', [PaymentController::class, 'processPayment']);
    });

    
    Route::get('/payments/{id}', [PaymentController::class, 'show']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');