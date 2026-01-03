<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout/login');
});

// LOGIN ACTION
Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login');

// LOGOUT
Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['admin.login'])->group(function () {
    Route::get('/dashboard', function () {
        return view('layout/pages/dashboard');
    })->name('dashboard');

    Route::get('/callers', function () {
        return view('layout/pages/callers');
    })->name('callers');

    Route::get('/leads', function () {
        return view('layout/pages/leads');
    })->name('leads');

    Route::get('/analytics', function () {
        return view('layout/pages/analytics');
    })->name('analytics');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');

    // Move admin users management routes inside the middleware group
    Route::prefix('admin/users')->group(function () {
        Route::post('/', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });

    Route::get('/profile', function () {
        return view('layout/pages/profile');
    })->name('profile');
});
