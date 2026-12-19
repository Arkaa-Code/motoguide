<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\MotorcycleController;
use App\Http\Controllers\ServiceHistoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaintenanceScheduleController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Hanya untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/panduan', [GuideController::class, 'index'])->name('guides.index');
    Route::get('/panduan/{article:slug}', [GuideController::class, 'show'])->name('guides.show');

    Route::resource('motorcycles', MotorcycleController::class)->except('show');
    Route::get('/service-histories', [ServiceHistoryController::class, 'index'])
        ->name('service-histories.index');
    Route::resource('motorcycles.service-histories', ServiceHistoryController::class)
        ->except(['index', 'show']);

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/articles')->name('index');
        Route::resource('articles', AdminArticleController::class)->except('show');
        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    });
    Route::resource('schedules', MaintenanceScheduleController::class)->except('show');
    Route::patch('/schedules/{schedule}/serviced', [MaintenanceScheduleController::class, 'markServiced'])
        ->name('schedules.serviced');

});