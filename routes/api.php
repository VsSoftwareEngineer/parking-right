<?php

use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\CashRemoversController;
use App\Http\Controllers\Api\Devices;
use App\Http\Controllers\Api\DevicesController;
use App\Http\Controllers\Api\EventsController;
use App\Http\Controllers\Api\LprCapturesController;
use App\Http\Controllers\Api\ParkmanTicketsController;
use App\Http\Controllers\Api\PbpRegistrationsController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\TariffController;
use App\Http\Controllers\Api\TrafficManagementController;
use App\Http\Controllers\Api\TransactionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('traffic-management')
    ->name('traffic_management.')
    ->group(function () {
        Route::controller(TrafficManagementController::class)->group(function () {
            Route::get('/list',  'index');
            Route::post('/store',  'store');
            Route::post('/generate-token', 'generateToken');
            Route::post('/verify-vehicle', 'verifyByPlateNumber');
        });
    });
