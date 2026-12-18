<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'active'])->group(function () {

    // Dashboard
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // Tasks
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');

    Route::get('/tasks/{task}', [TaskController::class, 'show'])
        ->name('tasks.show');

    // Admin-only pages
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/companies', function () {
            return view('admin.companies');
        })->name('admin.companies');

        Route::get('/departments', function () {
            return view('admin.departments');
        })->name('admin.departments');

        Route::get('/users', function () {
            return view('admin.users');
        })->name('admin.users');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
