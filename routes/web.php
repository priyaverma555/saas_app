<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Tenant\AuthController as TenantAuthController;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
use App\Http\Controllers\Tenant\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Super Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware('central')
    ->group(function () {
        Route::middleware('guest:admin')->group(function () {
            Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
            Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
        });

        Route::middleware('auth:admin')->group(function () {
            Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
            Route::get('/', AdminDashboardController::class)->name('dashboard');
            Route::get('dashboard', AdminDashboardController::class);

            Route::resource('tenants', TenantController::class)->only([
                'index',
                'create',
                'store',
                'show',
            ]);
            Route::patch('tenants/{tenant}/toggle-status', [TenantController::class, 'toggleStatus'])
                ->name('tenants.toggle-status');
        });
    });

/*
|--------------------------------------------------------------------------
| Tenant application (schema-isolated)
|--------------------------------------------------------------------------
*/
Route::prefix('t/{tenant}')
    ->middleware('tenant')
    ->name('tenant.')
    ->group(function () {
        Route::middleware('guest:web')->group(function () {
            Route::get('login', [TenantAuthController::class, 'showLoginForm'])->name('login');
            Route::post('login', [TenantAuthController::class, 'login'])->name('login.submit');
            Route::get('register', [TenantAuthController::class, 'showRegisterForm'])->name('register');
            Route::post('register', [TenantAuthController::class, 'register'])->name('register.submit');
        });

        Route::middleware('auth:web')->group(function () {
            Route::post('logout', [TenantAuthController::class, 'logout'])->name('logout');
            Route::get('/', TenantDashboardController::class)->name('dashboard');
            Route::get('dashboard', TenantDashboardController::class);
            Route::resource('tasks', TaskController::class);
        });
    });
