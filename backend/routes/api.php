<?php

use App\Http\Controllers\ClassController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Vidya Pradeepa Institute System
|--------------------------------------------------------------------------
| Maintained by Overall Leader (RDSL Randeniya - 36898) for cross-team
| API integration. Each Team Leader registers their module routes inside
| the designated prefix group below.
*/

Route::get('/health', function () {
    $dbConnected = false;

    try {
        DB::connection()->getPdo();
        $dbConnected = true;
    } catch (Throwable) {
        $dbConnected = false;
    }

    return response()->json([
        'status' => $dbConnected ? 'ok' : 'degraded',
        'service' => 'vidya-pradeepa-api',
        'database' => [
            'driver' => DB::getDriverName(),
            'connected' => $dbConnected,
        ],
    ], $dbConnected ? 200 : 503);
});

// Subject routes
Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects_list');
Route::post('/subjects', [SubjectController::class, 'store'])->name('subject_create');
Route::put('/subjects/{id}', [SubjectController::class, 'update'])->whereNumber('id')->name('subject_update');
Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->whereNumber('id')->name('subject_delete');

// Hall routes
Route::get('/halls', [HallController::class, 'index'])->name('halls_list');
Route::post('/halls', [HallController::class, 'store'])->name('hall_create');

// Timetable and schedule routes
Route::get('/timetable', [ScheduleController::class, 'timetable'])->name('timetable');
Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedule_create');
Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])
    ->whereNumber('id')
    ->name('schedule_delete');

// Class routes
Route::get('/classes', [ClassController::class, 'index'])->name('classes_list');
Route::post('/classes', [ClassController::class, 'store'])->name('class_create');
Route::put('/classes/{id}', [ClassController::class, 'update'])->whereNumber('id')->name('class_update');
Route::patch('/classes/{id}/deactivate', [ClassController::class, 'deactivate'])
    ->whereNumber('id')
    ->name('class_deactivate');

// Enrollment routes
Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enroll');
Route::patch('/enrollments/{id}/drop', [EnrollmentController::class, 'drop'])
    ->whereNumber('id')
    ->name('enrollment_drop');
Route::get('/classes/{classId}/roster', [EnrollmentController::class, 'roster'])
    ->whereNumber('classId')
    ->name('class_roster');
Route::get('/classes/popular', [EnrollmentController::class, 'popular'])->name('popular_classes');

// Expense routes
Route::get('/expense-categories', [ExpenseController::class, 'categories'])->name('expense_categories_list');
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expense_create');
Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses_list');
Route::get('/expenses/by-category', [ExpenseController::class, 'byCategory'])->name('expenses_by_category');

// Admin reports
Route::get('/reports/dashboard-counts', [ReportController::class, 'dashboardCounts'])->name('dashboard_counts');
Route::get('/reports/monthly-profit', [ReportController::class, 'monthlyProfit'])->name('monthly_profit');

// Team 01 (Leader: LMMD Silva) - Admin, Student/Parent Registration & POS Billing
Route::prefix('admin')->group(function (): void {
    //
});

// Team 02 (Leader: WVPDC Wickramasinghe) - Teacher Panel, Attendance & Income Reports
Route::prefix('teacher')->group(function (): void {
    //
});

// Team 03 (Leader: DANK Dissanayaka) - Student & Parent Portals, Notifications
Route::prefix('student')->group(function (): void {
    //
});

Route::prefix('parent')->group(function (): void {
    //
});
