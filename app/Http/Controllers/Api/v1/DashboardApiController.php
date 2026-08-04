<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\Department;
use App\Models\Holiday;
use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();

        $activeSession = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', Carbon::today())
            ->whereNull('check_out')
            ->first();

        $totalWorkedHoursToday = (float) Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', Carbon::today())
            ->sum('working_hours');

        $totalEmployees = User::whereNotNull('employee_code')->count();
        $presentToday = Attendance::where('attendance_date', $today)
            ->whereIn('status', ['present', 'late', 'half-day'])
            ->count();
        $onLeave = LeaveRequest::where('status', 'approved')
            ->where('from_date', '<=', $today)
            ->where('to_date', '>=', $today)
            ->count();
        $absentToday = max(0, $totalEmployees - $presentToday - $onLeave);
        $pendingApprovals = LeaveRequest::where('status', 'pending')->count() + OvertimeRequest::where('status', 'pending')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'employee_code' => $user->employee_code,
                    'role' => $user->roles->first()?->name ?? 'employee',
                ],
                'attendance_state' => [
                    'is_checked_in' => !is_null($activeSession),
                    'active_session' => $activeSession,
                    'total_hours_today' => $totalWorkedHoursToday,
                ],
                'metrics' => [
                    'total_employees' => $totalEmployees,
                    'present_today' => $presentToday,
                    'on_leave' => $onLeave,
                    'absent_today' => $absentToday,
                    'pending_approvals' => $pendingApprovals,
                ],
                'upcoming_holidays' => Holiday::where('holiday_date', '>=', $today)->orderBy('holiday_date')->limit(5)->get(),
                'announcements' => Announcement::where('is_active', true)->latest()->get(),
            ],
        ]);
    }

    public function checkIn(Request $request)
    {
        $user = $request->user();

        if (!$user->employee_code || $user->hasRole('admin')) {
            return response()->json(['success' => false, 'message' => 'Only employees can check in.'], 400);
        }

        $today = Carbon::today();
        $activeSession = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->whereNull('check_out')
            ->first();

        if ($activeSession) {
            return response()->json(['success' => false, 'message' => 'You are already checked in.'], 400);
        }

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'attendance_date' => $today,
            'check_in' => Carbon::now()->format('H:i'),
            'status' => 'present',
            'source' => 'api',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Checked in successfully!',
            'data' => $attendance,
        ]);
    }

    public function checkOut(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today();

        $activeSession = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->whereNull('check_out')
            ->first();

        if (!$activeSession) {
            return response()->json(['success' => false, 'message' => 'No active check-in session found.'], 400);
        }

        $checkOutTime = Carbon::now();
        $checkInTime = Carbon::parse($activeSession->attendance_date->format('Y-m-d') . ' ' . $activeSession->check_in);
        $hours = $checkInTime->floatDiffInHours($checkOutTime);

        $activeSession->update([
            'check_out' => $checkOutTime->format('H:i'),
            'working_hours' => number_format($hours, 2),
            'status' => 'present',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Checked out successfully!',
            'data' => $activeSession,
        ]);
    }
}
