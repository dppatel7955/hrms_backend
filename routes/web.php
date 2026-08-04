<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\KudosController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\SettingController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Executive Dashboard & Check-in
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/check-in', [DashboardController::class, 'checkIn'])->name('dashboard.check-in');
    Route::post('/dashboard/check-out', [DashboardController::class, 'checkOut'])->name('dashboard.check-out');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employees Management
    Route::resource('employees', EmployeeController::class);
    Route::post('/employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employees.toggle-status');

    // Attendance Management
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
    Route::get('/my-attendance', [AttendanceController::class, 'myAttendance'])->name('attendance.my');

    // Leave Management
    Route::get('/leave/requests', [LeaveController::class, 'requests'])->name('leave.requests');
    Route::post('/leave/requests/{leaveRequest}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
    Route::post('/leave/requests/{leaveRequest}/reject', [LeaveController::class, 'reject'])->name('leave.reject');
    Route::get('/leave/types', [LeaveController::class, 'types'])->name('leave.types');
    Route::post('/leave/types', [LeaveController::class, 'storeType'])->name('leave.types.store');
    Route::put('/leave/types/{type}', [LeaveController::class, 'updateType'])->name('leave.types.update');
    Route::delete('/leave/types/{type}', [LeaveController::class, 'destroyType'])->name('leave.types.destroy');
    Route::get('/leave/balances', [LeaveController::class, 'balances'])->name('leave.balances');
    Route::get('/leave/apply', [LeaveController::class, 'apply'])->name('leave.apply');
    Route::post('/leave/apply', [LeaveController::class, 'storeRequest'])->name('leave.store');

    // Overtime Management
    Route::get('/overtime/manager', [OvertimeController::class, 'index'])->name('overtime.manager');
    Route::get('/overtime/request', [OvertimeController::class, 'myRequests'])->name('overtime.request');
    Route::post('/overtime/request', [OvertimeController::class, 'store'])->name('overtime.store');
    Route::post('/overtime/{overtimeRequest}/approve', [OvertimeController::class, 'approve'])->name('overtime.approve');
    Route::post('/overtime/{overtimeRequest}/reject', [OvertimeController::class, 'reject'])->name('overtime.reject');

    // Payroll & Salary Management
    Route::get('/salary/list', [SalaryController::class, 'index'])->name('salary.list');
    Route::get('/salary/create', [SalaryController::class, 'create'])->name('salary.create');
    Route::post('/salary', [SalaryController::class, 'store'])->name('salary.store');
    Route::get('/salary/{salary}/edit', [SalaryController::class, 'edit'])->name('salary.edit');
    Route::put('/salary/{salary}', [SalaryController::class, 'update'])->name('salary.update');
    Route::delete('/salary/{salary}', [SalaryController::class, 'destroy'])->name('salary.destroy');
    Route::get('/salary/{salary}/download', [SalaryController::class, 'download'])->name('salary.download');

    // Departments & Designations
    Route::resource('departments', DepartmentController::class)->except(['create', 'edit', 'show']);
    Route::resource('designations', DesignationController::class)->except(['create', 'edit', 'show']);

    // Holidays
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
    Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    // Documents
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents/folder', [DocumentController::class, 'createFolder'])->name('documents.folder');
    Route::post('/documents/upload', [DocumentController::class, 'uploadFile'])->name('documents.upload');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Assets Management
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    Route::post('/assets/{asset}/assign', [AssetController::class, 'assign'])->name('assets.assign');
    Route::post('/assets/assignments/{assignment}/return', [AssetController::class, 'returnAsset'])->name('assets.return');

    // Recruitment / ATS
    Route::get('/recruitment', [RecruitmentController::class, 'index'])->name('recruitment.index');
    Route::post('/recruitment/jobs', [RecruitmentController::class, 'storeJob'])->name('recruitment.jobs.store');
    Route::put('/recruitment/jobs/{jobListing}', [RecruitmentController::class, 'updateJob'])->name('recruitment.jobs.update');
    Route::delete('/recruitment/jobs/{jobListing}', [RecruitmentController::class, 'destroyJob'])->name('recruitment.jobs.destroy');
    Route::get('/recruitment/applicants/{job_id?}', [RecruitmentController::class, 'applicants'])->name('applicants.index');
    Route::post('/recruitment/applicants/{applicant}/status', [RecruitmentController::class, 'updateApplicantStatus'])->name('applicants.status');

    // Kudos / Recognition Wall
    Route::get('/kudos', [KudosController::class, 'index'])->name('kudos.index');
    Route::post('/kudos', [KudosController::class, 'store'])->name('kudos.store');

    // Roles & Permissions
    Route::get('/roles', [RoleController::class, 'index'])->name('roles');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

    // Settings, Reports & Activity
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');
});

require __DIR__.'/auth.php';
