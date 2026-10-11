<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/courses');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
