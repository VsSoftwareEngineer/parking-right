<?php

use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ManageAccessController;
use App\Http\Controllers\DashboardController as UserDashboardController;
use App\Http\Controllers\HistoricalEventController;
use App\Http\Controllers\PowerBiController;
use App\Http\Controllers\TrafficManagementController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TrafficInfoController;
use App\Http\Controllers\UploadFileController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        // Redirect logged-in users to their appropriate dashboard based on their role
        if (Auth::user()->role === 'admin') {
            return redirect('admin/dashboard');
        }
        return redirect('auth/dashboard');
    }
    return redirect('/auth/login');
});

Route::middleware(['user_with_expiration'])->group(function () {
    // User Login Interaction
    Route::prefix('auth')
        ->name('auth.')
        ->group(function () {
            Route::get('/login', function () {
                return view('auth.login'); // Your login view
            })->name('login');
            Route::get('/dashboard', function () {
                return (new UserDashboardController())->index();
            })->name('dashboard');

            // Parking Rights
            Route::get('/current-traffic-management', function () {
                return (new TrafficManagementController())->index();
            })->name('current_traffic_management');
            Route::get('/archived-traffic-management', function () {
                return (new TrafficManagementController())->archived();
            })->name('archived_traffic_management');

            Route::post('/upload-traffic', [UploadFileController::class, 'import'])->name('traffic.upload');


            // Historical Events
            Route::prefix('historical-events')
                ->name('historical_event.')
                ->group(function () {
                    Route::get('/list', function () {
                        return (new HistoricalEventController())->index();
                    })->name('event_list');
                    Route::get('/edit/{id}', [HistoricalEventController::class, 'edit'])->name('edit_event');
                });

            Route::get('/traffic-info', function () {
                return (new TrafficInfoController())->index();
            })->name('traffic_info');

            Route::get('/power-bi', [PowerBiController::class, 'index'])->name('power_bi');


            Route::get('/logout-user', [UserDashboardController::class, 'logout'])->name('logout_user');
        });

    // Settings
    Route::prefix('setting')
        ->name('setting.')
        ->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name(name: 'setting');
            Route::put('/change-password', [SettingController::class, 'changePassword'])->name('change_password');
        });

    // Activity Log
    Route::prefix('activity-log')
        ->name('activity_log.')
        ->group(function () {
            Route::get('/', [ActivityLogController::class, 'index'])->name(name: 'activity_log_list');
        });
});

Route::get('/admin', function () {
    if (Auth::check()) {
        // Redirect logged-in admin users to the admin dashboard
        if (Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/auth/dashboard'); // Redirect non-admin users to user dashboard
    }
    return redirect('/admin/login');
});

Route::middleware(['admin_with_expiration'])->group(function () {
    // Admin Login Interaction
    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/login', function () {
                return view('admin.auth.login'); // Admin login view
            })->name('login');
            Route::get('/dashboard', function () {
                return (new DashboardController())->index();
            })->name('dashboard');
            Route::get('/logout-admin', [DashboardController::class, 'logout'])->name('logout_admin');
            // Other protected routes
        });
});
