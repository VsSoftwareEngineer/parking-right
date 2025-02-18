<?php

use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\Devices;
use App\Http\Controllers\Api\DevicesController;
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
            Route::get('/generate-token', 'generateToken');
        });

        Route::prefix('orikan')
            ->name('orikan.')
            ->group(function () {
                Route::controller(DevicesController::class)->group(function () {
                    Route::get('/devices-list',  'index');
                    Route::post('/device-store',  'deviceStore');
                });

                Route::controller(TransactionsController::class)->group(function () {
                    Route::get('/transaction-list',  'index');
                    Route::post('/transaction-store',  'store');
                });

                Route::controller(TariffController::class)->group(function () {
                    Route::get('/tariff-list',  'index');
                    Route::post('/tariff-store',  'store');
                    Route::get('/tariff-show/{id}',  'show');
                    Route::put('/tariff-update/{id}',  'update');
                    Route::delete('/tariff-delete/{id}',  'destroy');
                });

                Route::controller(CalendarController::class)->group(function () {
                    Route::get('/calendar-list',  'index');
                    Route::post('/calendar-store',  'store');
                    Route::get('/calendar-show/{id}',  'show');
                    Route::put('/calendar-update/{id}',  'update');
                    Route::delete('/calendar-delete/{id}',  'destroy');
                });

                Route::controller(StatusController::class)->group(function () {
                    Route::get('/statuses-list',  'index');
                    Route::post('/status-store',  'store');
                });

                Route::controller(PbpRegistrationsController::class)->group(function () {
                    Route::get('/pbp-list',  'index');
                    Route::post('/pbp-store',  'store');
                    Route::get('/pbp-show/{id}',  'show');
                });
            });
    });
