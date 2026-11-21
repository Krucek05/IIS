<?php

use App\Http\Controllers\Admin\PoolController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseEnrollmentController;
use App\Http\Controllers\CustomerHistoryController;
use App\Http\Controllers\Instructor\AttendanceController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\IncidentController;
use App\Http\Controllers\Instructor\VisitController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\PoolOccupancyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInfoController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OverviewController::class, 'index']);
Route::get('/overview', [OverviewController::class, 'index'])->name('overview');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/pools', [PoolOccupancyController::class, 'index'])->name('pools.occupancy');
Route::get('/info', [PublicInfoController::class, 'index'])->name('info.index');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.show');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::middleware('role:customer,instructor,admin')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/my/history', [CustomerHistoryController::class, 'index'])->name('customer.history');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::post('/courses/{course}/enroll', [CourseEnrollmentController::class, 'store'])->name('courses.enroll');
    Route::delete('/courses/{course}/enroll', [CourseEnrollmentController::class, 'destroy'])->name('courses.unenroll');
});

Route::prefix('instructor')->name('instructor.')->middleware('role:instructor,admin')->group(function (): void {
    Route::get('/overview', [OverviewController::class, 'instructorOverview'])->name('overview');
    Route::get('/courses', [InstructorCourseController::class, 'index'])->name('courses.index');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/lessons/{lesson}/attendance/bulk', [AttendanceController::class, 'saveBulk'])->name('attendance.save');
    Route::post('/courses', [InstructorCourseController::class, 'store'])->name('courses.store');
    Route::patch('/courses/{course}', [InstructorCourseController::class, 'update'])->name('courses.update');
    Route::post('/courses/{course}/lessons', [InstructorCourseController::class, 'storeLesson'])->name('lessons.store');
    Route::delete('/lessons/{lesson}', [InstructorCourseController::class, 'destroyLesson'])->name('lessons.destroy');

    Route::post('/lessons/{lesson}/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

    Route::post('/visits/check-in', [VisitController::class, 'checkIn'])->name('visits.checkin');
    Route::patch('/visits/{visit}/check-out', [VisitController::class, 'checkOut'])->name('visits.checkout');

    Route::post('/incidents', [IncidentController::class, 'store'])->name('incidents.store');
});

Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'storeInstructor'])->name('users.store');
    Route::post('/instructors', [UserController::class, 'storeInstructor'])->name('instructors.store');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');

    Route::get('/pools', [PoolController::class, 'index'])->name('pools.index');
    Route::post('/pools', [PoolController::class, 'store'])->name('pools.store');
    Route::patch('/pools/{pool}', [PoolController::class, 'update'])->name('pools.update');
    Route::patch('/opening-hours/{openingHour}', [PoolController::class, 'updateOpeningHour'])->name('opening-hours.update');
    Route::post('/ticket-types', [TicketController::class, 'storeType'])->name('ticket-types.store');
    Route::patch('/ticket-types/{ticketType}', [TicketController::class, 'updateType'])->name('ticket-types.update');
});
