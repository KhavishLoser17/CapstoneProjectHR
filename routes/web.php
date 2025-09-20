<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ReimburseController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Authentication
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.submit');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Requires Auth)
|--------------------------------------------------------------------------
*/


Route::middleware(['auth'])->group(function () {

    /*
    |---------------------------
    | Attendance Routes
    |---------------------------
    */
    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');

        // QR Code Generator
        Route::get('/generate-qr', [AttendanceController::class, 'generateQR'])->name('attendance.generate-qr');

           // Scan form
        Route::get('/scan', [AttendanceController::class, 'showScanForm'])->name('attendance.scan');
        Route::post('/scan', [AttendanceController::class, 'processScan'])->name('attendance.process-scan');
        
        // Attendance records
        Route::get('/records', [AttendanceController::class, 'records'])->name('attendance.records');
    });

    /*
    |---------------------------
    | Leave Routes
    |---------------------------
    */
    Route::get('/leave-page', [LeaveController::class, 'leave'])->name('leave');
    Route::post('/leave', [LeaveController::class, 'store'])->name('leave.store');
    Route::post('/leave/cancel/{id}', [LeaveController::class, 'cancel'])->name('leave.cancel');
    Route::get('/leave/history', [LeaveController::class, 'history'])->name('leave.history');
    Route::post('/leave/{id}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
    Route::post('/leave/{id}/reject', [LeaveController::class, 'reject'])->name('leave.reject');

    /*
    |---------------------------
    | Schedule Routes
    |---------------------------
    */
    Route::get('/schedule', [ScheduleController::class, 'schedule'])->name('schedule');

    // AJAX API Routes for schedule management
    Route::get('/schedule/calendar-data', [ScheduleController::class, 'getCalendarData'])->name('schedule.calendar.data');
    Route::get('/schedule/shifts/{shift}', [ScheduleController::class, 'show'])->name('schedule.shifts.show');
    Route::post('/schedule/shifts', [ScheduleController::class, 'store'])->name('schedule.shifts.store');
    Route::put('/schedule/shifts/{shift}', [ScheduleController::class, 'update'])->name('schedule.shifts.update');
    Route::delete('/schedule/shifts/{shift}', [ScheduleController::class, 'destroy'])->name('schedule.shifts.destroy');
    Route::get('/schedule/export', [ScheduleController::class, 'export'])->name('schedule.export');

    /*
    |---------------------------
    | Reimburse (Claims) Routes
    |---------------------------
    */
    Route::get('/claims', [ReimburseController::class, 'claims'])->name('claims.reimburse');
    Route::post('/claims', [ReimburseController::class, 'store'])->name('claims.store');
    Route::put('/claims/{id}', [ReimburseController::class, 'update'])->name('claims.update');
    Route::delete('/claims/{id}', [ReimburseController::class, 'destroy'])->name('claims.destroy');
    Route::post('/claims/{id}/status', [ReimburseController::class, 'updateStatus'])->name('claims.status');

    /*
    |---------------------------
    | Dashboard
    |---------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

});
