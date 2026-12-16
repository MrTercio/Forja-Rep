<?php

use App\Http\Controllers\Admin\ExerciseCatalogController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\RoutinesController;
use App\Http\Controllers\WorkoutSessionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/rankings', [LeaderboardController::class, 'index'])->name('rankings');
Route::get('/routines', [RoutinesController::class, 'index'])->name('routines.index');
Route::get('/routines/{routine}', [RoutinesController::class, 'show'])->whereNumber('routine')->name('routines.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:6,1,forgot-password')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->middleware('throttle:6,1,reset-password')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/workouts', [WorkoutSessionController::class, 'index'])->name('workouts.index');
    Route::get('/routines/create', [RoutinesController::class, 'create'])->name('routines.create');
    Route::post('/routines', [RoutinesController::class, 'store'])->name('routines.store');
    Route::get('/routines/{routine}/edit', [RoutinesController::class, 'edit'])->whereNumber('routine')->name('routines.edit');
    Route::put('/routines/{routine}', [RoutinesController::class, 'update'])->whereNumber('routine')->name('routines.update');
    Route::delete('/routines/{routine}', [RoutinesController::class, 'destroy'])->whereNumber('routine')->name('routines.destroy');
    Route::post('/routines/{routine}/complete', [RoutinesController::class, 'complete'])->whereNumber('routine')->name('routines.complete');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::middleware(['auth', 'can:manage-exercises'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/exercises', [ExerciseCatalogController::class, 'index'])->name('exercises.index');
    Route::get('/exercises/create', [ExerciseCatalogController::class, 'create'])->name('exercises.create');
    Route::post('/exercises', [ExerciseCatalogController::class, 'store'])->name('exercises.store');
    Route::get('/exercises/{exercise}/edit', [ExerciseCatalogController::class, 'edit'])->whereNumber('exercise')->name('exercises.edit');
    Route::put('/exercises/{exercise}', [ExerciseCatalogController::class, 'update'])->whereNumber('exercise')->name('exercises.update');
    Route::delete('/exercises/{exercise}', [ExerciseCatalogController::class, 'destroy'])->whereNumber('exercise')->name('exercises.destroy');
});