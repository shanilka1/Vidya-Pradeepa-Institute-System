<?php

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
    } catch (\Throwable) {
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
