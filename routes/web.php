<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskStatusController;
use App\Http\Controllers\TaskTrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.mark-all-read');

    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])
        ->name('notifications.open');

    // Task Trash Routes
    Route::get('/tasks/trash', [TaskTrashController::class, 'index'])
        ->name('tasks.trash');

    Route::patch('/tasks/trash/{task}/restore', [TaskTrashController::class, 'restore'])
        ->name('tasks.restore');

    Route::delete('/tasks/trash/{task}/force', [TaskTrashController::class, 'forceDelete'])
        ->name('tasks.force-delete');

    // Task Comments Routes
    Route::post('/tasks/{task}/comments', [TaskCommentController::class, 'store'])
        ->name('tasks.comments.store');

    Route::delete('/tasks/{task}/comments/{comment}', [TaskCommentController::class, 'destroy'])
        ->name('tasks.comments.destroy');

    // Task Status Route
    Route::patch('/tasks/{task}/status', [TaskStatusController::class, 'update'])
        ->name('tasks.status.update');

    // Task Management Routes
    Route::resource('tasks', TaskController::class);

    // Admin Management Routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        Route::resource('companies', CompanyController::class);

        Route::resource('departments', DepartmentController::class);

        Route::resource('users', UserController::class);

        Route::patch(
            '/users/{user}/reset-password',
            [UserController::class, 'resetPassword']
        )->name('users.reset-password');
    });

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
