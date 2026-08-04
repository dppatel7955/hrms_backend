<?php

use App\Http\Controllers\Api\v1\AttendanceApiController;
use App\Http\Controllers\Api\v1\AuthApiController;
use App\Http\Controllers\Api\v1\DashboardApiController;
use App\Http\Controllers\Api\v1\EmployeeApiController;
use App\Http\Controllers\Api\v1\LeaveApiController;
use App\Http\Controllers\Api\v1\MasterApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Public Authentication Endpoints
    Route::post('/auth/login', [AuthApiController::class, 'login']);

    // Protected API Endpoints (Requires Sanctum Bearer Token)
    Route::middleware('auth:sanctum')->group(function () {
        // Auth User & Token Management
        Route::get('/auth/user', [AuthApiController::class, 'user']);
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);

        // Executive Dashboard & Clock-in API
        Route::get('/dashboard', [DashboardApiController::class, 'index']);
        Route::post('/dashboard/check-in', [DashboardApiController::class, 'checkIn']);
        Route::post('/dashboard/check-out', [DashboardApiController::class, 'checkOut']);

        // Employees REST API
        Route::apiResource('employees', EmployeeApiController::class);

        // Attendance REST API
        Route::get('/attendance', [AttendanceApiController::class, 'index']);

        // Leave Management API
        Route::get('/leave/requests', [LeaveApiController::class, 'requests']);
        Route::get('/leave/balances', [LeaveApiController::class, 'balances']);
        Route::post('/leave/apply', [LeaveApiController::class, 'apply']);

        // Master Data API
        Route::get('/master/departments', [MasterApiController::class, 'departments']);
        Route::get('/master/designations', [MasterApiController::class, 'designations']);
        Route::get('/master/shifts', [MasterApiController::class, 'shifts']);
        Route::get('/master/holidays', [MasterApiController::class, 'holidays']);
    });
});
