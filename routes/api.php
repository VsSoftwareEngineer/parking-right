<?php

use App\Http\Controllers\Api\TrafficManagementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('traffic-management')
    ->name('traffic_management.')
    ->group(function () {
        Route::controller(TrafficManagementController::class)->group(function () {
            Route::get('/list',  'index');
            Route::post('/store',  'store');
            Route::get('/generate-token', 'generateToken');
        });
    });
