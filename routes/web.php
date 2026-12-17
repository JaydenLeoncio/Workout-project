<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgendaEventController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\WorkoutPlanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WorkoutPlanController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::resource('workout-plans', WorkoutPlanController::class);
    Route::resource('agenda-events', AgendaEventController::class);
    Route::resource('meals', MealController::class);
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
});
