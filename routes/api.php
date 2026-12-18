<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DriverApiController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;



Route::post('/driver/login', [DriverApiController::class, 'login']);
Route::post('/driver/forgot-password', [DriverApiController::class, 'forgotPassword']);

Route::middleware('auth:sanctum')->group(function () {

    // Default user endpoint
    Route::get('/user', function () {
        return auth()->user();
    });

    Route::get('/driver/profile', [DriverApiController::class, 'getProfile']);
    Route::post('/driver/profile-update', [DriverApiController::class, 'updateProfile']);
    Route::post('/driver/change-password', [DriverApiController::class, 'changePassword']);
    Route::post('/driver/orders', [DriverApiController::class, 'getOrders']);
    Route::get('/driver/order-history', [DriverApiController::class, 'orderHistory']);
    Route::post('/location/update', [DriverApiController::class, 'updateLocation']);
    Route::get('/driver/profile', [DriverApiController::class, 'getProfile']); // admin views driver
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/driver/is-online', [DriverApiController::class, 'updateIsOnline']);
    Route::post('/driver/available-status', [DriverApiController::class, 'updateAvailableStatus']);
    // Route::get('/driver/orders/{order_number}',[DriverApiController::class, 'getOrderByNumber']);
    Route::post('/orders/{orderNumber}/status', [OrderController::class, 'apiUpdateStatus']);
    Route::post('/cod-history', [DriverApiController::class, 'codHistory']);
    Route::post('/request-cod-clearance', [DriverApiController::class, 'requestCodClearance']);
    Route::get('/get-info', [DriverApiController::class, 'getInfo']);
    Route::get('/driver/orders/{orderNumber}', [DriverApiController::class, 'getSingleOrder']);
    Route::get('/orders', [DriverApiController::class, 'getOrdersByDriver']);
  
});
