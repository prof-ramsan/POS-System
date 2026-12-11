<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;

Route::redirect('/', '/login');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // Admin-only test route
    Route::get('/admin/test', function () {
        return 'Admin access granted.';
    })->middleware('role:Admin')->name('admin.test');

    // Management test route
    Route::get('/management/test', function () {
        return 'Management access granted.';
    })->middleware('role:Admin,Manager')->name('management.test');

    // Admin and Manager: create, edit, update and delete
    Route::middleware('role:Admin,Manager')->group(function () {
        Route::resource('categories', CategoryController::class)
            ->except(['index', 'show']);

        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);
    });

    // All authenticated users: view lists
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');


    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    // Admin and Manager: manage customers and suppliers
    Route::middleware('role:Admin,Manager')->group(function () {
        Route::resource('customers', CustomerController::class)
            ->except(['index', 'show']);

        Route::resource('suppliers', SupplierController::class)
            ->except(['index', 'show']);
    });

    // All authenticated users: view customer and supplier lists
    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->name('suppliers.index');
});
