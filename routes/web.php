<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('customers.index'));

// Users
Route::resource('users', UserController::class)->only(['index', 'store', 'destroy']);

// Customers
Route::resource('customers', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);
Route::patch('customers/{customer}/status', [CustomerController::class, 'updateStatus'])->name('customers.status');

// Services
Route::resource('services', ServiceController::class)->only(['index', 'store', 'update', 'destroy']);
Route::patch('services/{service}/status', [ServiceController::class, 'updateStatus'])->name('services.status');

// Subscriptions
Route::resource('subscriptions', SubscriptionController::class)->only(['index', 'store', 'destroy']);
Route::patch('subscriptions/{subscription}/status', [SubscriptionController::class, 'updateStatus'])->name('subscriptions.status');

// Auth
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');
