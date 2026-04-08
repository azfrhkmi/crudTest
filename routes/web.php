<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\SuperadminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;
use App\Models\SiteSetting;

Route::get('/', function () {
    $adText = SiteSetting::where('key', 'homepage_ad_text')->first()?->value;
    return view('welcome', compact('adText'));
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:developer'])->group(function() {
    Route::get('/developer/dashboard', [DeveloperController::class, 'index'])->name('developer.dashboard');
    Route::post('/developer/ad', [DeveloperController::class, 'updateAd'])->name('developer.updateAd');
    Route::get('/developer/audit-logs', [DeveloperController::class, 'auditLogs'])->name('developer.audit');
});

Route::middleware(['auth', 'role:superadmin'])->group(function() {
    Route::get('/superadmin/dashboard', [SuperadminController::class, 'index'])->name('superadmin.dashboard');
    Route::put('/superadmin/admins/{user}', [SuperadminController::class, 'update'])->name('superadmin.admins.update');
    Route::delete('/superadmin/admins/{user}', [SuperadminController::class, 'destroy'])->name('superadmin.admins.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function() {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/clients', [AdminController::class, 'store'])->name('admin.clients.store');
    Route::put('/admin/clients/{user}', [AdminController::class, 'update'])->name('admin.clients.update');
    Route::delete('/admin/clients/{user}', [AdminController::class, 'destroy'])->name('admin.clients.destroy');
});

Route::middleware(['auth', 'role:client'])->group(function() {
    Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
    Route::post('/client/products', [ClientController::class, 'store'])->name('client.products.store');
});

Route::middleware(['auth', 'role:customer'])->group(function() {
    Route::get('/customer/dashboard', [\App\Http\Controllers\CustomerController::class, 'index'])->name('customer.dashboard');
    Route::post('/customer/products/{product}/buy', [\App\Http\Controllers\CustomerController::class, 'buy'])->name('customer.products.buy');
});

require __DIR__.'/auth.php';
