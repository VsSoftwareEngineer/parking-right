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
            Route::post('/verify-vehicle-en-yasin', 'verifyVehicleEnYasin');
            Route::post('/verify-vehicle', 'verifyByPlateNumber');
        });

        Route::prefix('orikan')
            ->name('orikan.')
            ->group(function () {
                Route::controller(DevicesController::class)->group(function () {
                    Route::any('/devices-list',  'index');
                    Route::any('/device-store',  'deviceStore');
                });

                Route::controller(TransactionsController::class)->group(function () {
                    Route::any('/transaction-list',  'index');
                    Route::post('/transaction-store',  'store');
                });

                Route::controller(TariffController::class)->group(function () {
                    Route::any('/tariff-list',  'index');
                    Route::post('/tariff-store',  'store');
                    Route::any('/tariff-show/{id}',  'show');
                    Route::put('/tariff-update/{id}',  'update');
                    Route::delete('/tariff-delete/{id}',  'destroy');
                });

                Route::controller(CalendarController::class)->group(function () {
                    Route::any('/calendar-list',  'index');
                    Route::post('/calendar-store',  'store');
                    Route::any('/calendar-show/{id}',  'show');
                    Route::put('/calendar-update/{id}',  'update');
                    Route::delete('/calendar-delete/{id}',  'destroy');
                });

                Route::controller(StatusController::class)->group(function () {
                    Route::any('/statuses-list',  'index');
                    Route::post('/status-store',  'store');
                });

                Route::controller(PbpRegistrationsController::class)->group(function () {
                    Route::any('/pbp-list',  'index');
                    Route::post('/pbp-store',  'store');
                    Route::any('/pbp-show/{id}',  'show');
                });

                Route::controller(CashRemoversController::class)->group(function () {
                    Route::any('/cash-remover-list',  'index');
                    Route::post('/cash-remover-store',  'store');
                    Route::any('/cash-remover-show/{id}',  'show');
                    Route::put('/cash-remover-update/{id}',  'update');
                    Route::delete('/cash-remover-delete/{id}',  'destroy');
                });

                Route::controller(EventsController::class)->group(function () {
                    Route::any('/events-list',  'index');
                    Route::post('/event-store',  'store');
                    Route::any('/event-show/{id}',  'show');
                    Route::put('/event-update/{id}',  'update');
                    Route::delete('/event-delete/{id}',  'destroy');
                });

                Route::controller(ParkmanTicketsController::class)->group(function () {
                    Route::any('/parkman-ticket-list',  'index');
                    Route::post('/parkman-ticket-store',  'store');
                    Route::any('/parkman-ticket-show/{id}',  'show');
                    Route::put('/parkman-ticket-update/{id}',  'update');
                    Route::delete('/parkman-ticket-delete/{id}',  'destroy');
                });

                Route::controller(LprCapturesController::class)->group(function () {
                    Route::any('/lpr-capture-list',  'index');
                    Route::post('/lpr-capture-store',  'store');
                    Route::any('/lpr-capture-show/{id}',  'show');
                    Route::put('/lpr-capture-update/{id}',  'update');
                    Route::delete('/lpr-capture-delete/{id}',  'destroy');
                });
            });
    });
