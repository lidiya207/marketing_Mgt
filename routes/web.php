<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Product Routes (Admin only)
    Route::middleware(['admin'])->group(function () {
        Route::resource('products', App\Http\Controllers\ProductController::class);
        Route::resource('users', App\Http\Controllers\UserController::class);
    });
    
    // Campaign Routes (Admin and Marketing Staff)
    Route::middleware(['marketing'])->group(function () {
        Route::resource('campaigns', App\Http\Controllers\CampaignController::class);
        Route::resource('leads', App\Http\Controllers\LeadController::class);
        Route::get('/campaigns/{campaign}/leads', [App\Http\Controllers\CampaignController::class, 'showLeads'])->name('campaigns.leads');
    });
    
    // Reports Routes
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/campaigns', [App\Http\Controllers\ReportController::class, 'campaigns'])->name('reports.campaigns');
    Route::get('/reports/leads', [App\Http\Controllers\ReportController::class, 'leads'])->name('reports.leads');
    Route::get('/reports/performance', [App\Http\Controllers\ReportController::class, 'performance'])->name('reports.performance');
});

