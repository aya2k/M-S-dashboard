<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\OurClientController;
use App\Http\Controllers\Api\OurProController;
use App\Http\Controllers\Api\EmailSubscriberController;
use App\Http\Controllers\BlogController;

 

Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::apiResource('services', ServiceController::class);
     Route::apiResource('services', BlogController::class);
    
    Route::apiResource('settings', SettingController::class);
    Route::apiResource('our-clients', OurClientController::class);
    Route::apiResource('whyUs', OurProController::class);
    Route::get('subscribers', [EmailSubscriberController::class, 'index']);
    Route::post('subscribers', [EmailSubscriberController::class, 'store']);
    Route::delete('subscribers/{id}', [EmailSubscriberController::class, 'destroy']);
           
});
