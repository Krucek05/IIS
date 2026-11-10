<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/overview');
Route::get('/overview', [OverviewController::class, 'index'])->name('overview');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::view('/login', 'auth.login')->name('login.view');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/instructors', [UserController::class, 'storeInstructor'])->name('instructors.store');
});
