<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\VendorController;
use App\Http\Controllers\Api\Admin\OfferController;
use App\Http\Controllers\Api\Customer\OfferController as CustomerOfferController;
use App\Http\Controllers\Api\Customer\ApplicationController;
use App\Http\Controllers\Api\PostbackController;
use App\Http\Controllers\Api\Admin\ApplicationController as AdminApplicationController;

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::post('/postback', [PostbackController::class, 'handle']);

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::apiResource('vendors', VendorController::class);

        Route::apiResource('offers', OfferController::class);


    Route::get('/applications',[AdminApplicationController::class, 'index']);

   Route::put('/applications/{id}/status',[AdminApplicationController::class, 'updateStatus']);
});

Route::middleware(['auth:sanctum'])
    ->prefix('customer')
    ->group(function () {

        Route::get('/offers', [CustomerOfferController::class, 'index']);

        Route::post('/offers/{id}/apply', [ApplicationController::class, 'apply']);

        Route::get('/applications', [ApplicationController::class, 'index']);
});