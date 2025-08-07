<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CurrencyController;

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    
    // Payments
    Route::resource('payments', PaymentController::class);
    Route::post('/payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
    Route::post('/payments/{payment}/mark-paid', [PaymentController::class, 'markAsPaid'])->name('payments.mark-paid');
    
    // Employees
    Route::resource('employees', EmployeeController::class);
    
    // Currency Management
    Route::get('/currency-rates', [CurrencyController::class, 'index'])->name('currency.index');
    Route::post('/currency-rates', [CurrencyController::class, 'store'])->name('currency.store');
    Route::post('/currency-rates/update-from-api', [CurrencyController::class, 'updateFromAPI'])->name('currency.update-api');
    Route::get('/currency-rates/convert', [CurrencyController::class, 'convert'])->name('currency.convert');
    
    // Admin Only Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [AuthController::class, 'register']);
        
        // User Management
        Route::get('/users', function() {
            return view('users.index');
        })->name('users.index');
    });
});
