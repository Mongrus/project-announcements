<?php

use App\Http\Controllers\Announcement\AnnouncementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Subcategory\SubcategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

// Начальный маршрут
Route::get('/', [HomeController::class, 'index'])->name('welcome');

// Маршруты для аунтифицированных пользователей
Route::middleware('auth')->group(function () {
    // Маршруты только для пользователей находящихся не в бане
    Route::middleware('not_banned')->group(function () {
        Route::get('/announcement/create', [AnnouncementController::class, 'create'])->name('announcement.create');
        Route::post('/announcement', [AnnouncementController::class, 'store'])->name('announcement.store');
        Route::get('/announcement/moderation', [AnnouncementController::class, 'moderation'])->name('announcement.moderation');
        Route::delete('/announcement/{announcement}', [AnnouncementController::class, 'delete'])->name('announcement.delete');
        Route::post('/announcement/{announcement}', [AnnouncementController::class, 'confirmed'])->name('announcement.confirmed');
    });

    // Работа с БД пользователей
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::patch('/ban/{user}', [UserController::class, 'banned'])->name('user.banned');
    Route::get('/users/{user}/update', [UserController::class, 'edit'])->name('user.edit');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('user.update');

    // Разлог
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

// Маршруты для всех
Route::get('/category', [CategoryController::class, 'index'])->name('category');
Route::get('/category/{category}', [SubcategoryController::class, 'index'])->name('subcategory');
Route::get('/category/{category}/{subcategory}', [AnnouncementController::class, 'index'])->name('announcement');

// Маршруты для не авторизованных
Route::middleware('guest')->group(function () {

    // Регистраиця и авторизация
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});
