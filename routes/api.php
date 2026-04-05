<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\SubscriptionController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('plans')->group(function () {
        Route::get('/', [PlanController::class, 'index']);
        Route::post('/', [PlanController::class, 'store']);
    });

    Route::prefix('subscriptions')->group(function () {
        Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);
        Route::post('/pay', [SubscriptionController::class, 'pay']);
    });

});
