<?php

use App\Http\Controllers\Admin\PoolController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/courses');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/instructors', [UserController::class, 'storeInstructor'])->name('instructors.store');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');

    Route::get('/pools', [PoolController::class, 'index'])->name('pools.index');
    Route::post('/pools', [PoolController::class, 'store'])->name('pools.store');
    Route::patch('/pools/{pool}', [PoolController::class, 'update'])->name('pools.update');
});
