<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Setting;
use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use App\Models\OvertimeRequest;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\Shift;
use App\Support\AttendanceRules;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();
        $overviewFilter = $request->input('overviewFilter', 'today');

        // Refresh / fetch attendance for current user if applicable
        $todaysSessions = [];
        $activeSession = null;
        $todaysAttendance = null;
        $totalWorkedHoursToday = 0.0;

        if ($user->employee_code && !$user->hasRole('admin')) {
            $sessions = Attendance::where('user_id', $user->id)
                ->whereDate('attendance_date', Carbon::today())
                ->orderBy('id', 'asc')
                ->get();

            $todaysSessions = $sessions;
            $activeSession = $sessions->firstWhere('check_out', null);
            $todaysAttendance = $activeSession ?? $sessions->last();
            $totalWorkedHoursToday = (float) $sessions->sum('working_hours');
        }

        $geofencingEnabled = filter_var(Setting::getValue('geofencing_enabled', '0'), FILTER_VALIDATE_BOOLEAN);

        // Global metrics calculation
        $totalEmployees = User::whereNotNull('employee_code')->count();
        $presentToday = Attendance::where('attendance_date', $today)
            ->whereIn('status', ['present', 'late', 'half-day'])
            ->count();
        $onLeave = LeaveRequest::where('status', 'approved')
            ->where('from_date', '<=', $today)
            ->where('to_date', '>=', $today)
            ->count();
        $absentToday = max(0, $totalEmployees - $presentToday - $onLeave);
        $lateToday = Attendance::where('attendance_date', $today)
            ->where('status', 'late')
            ->count();
        $newJoiners = User::where('created_at', '>=', now()->startOfMonth())->count();
        $todaysBirthdays = User::whereMonth('dob', now()->month)
            ->whereDay('dob', now()->day)
            ->count();
        $pendingApprovals = LeaveRequest::where('status', 'pending')->count() + OvertimeRequest::where('status', 'pending')->count();

        // Department breakdown
        $todayAttendances = Attendance::where('attendances.attendance_date', $today)
            ->whereIn('attendances.status', ['present', 'late', 'half-day'])
            ->join('users', 'attendances.user_id', '=', 'users.id')
            ->select('users.department_id', DB::raw('count(*) as count'))
            ->groupBy('users.department_id')
            ->pluck('count', 'department_id')
            ->toArray();

        $departments = Department::withCount('users')->get();
        $departmentsData = [];
        foreach ($departments as $dept) {
            $deptEmployees = $dept->users_count;
            $deptPresent = $todayAttendances[$dept->id] ?? 0;
            $pct = $deptEmployees > 0 ? round(($deptPresent / $deptEmployees) * 100, 1) : 0;
            $departmentsData[] = [
                'name' => $dept->name,
                'employees' => $deptEmployees,
                'present' => $deptPresent,
                'percentage' => $pct
            ];
        }

        // Recent Attendance List
        $usersList = User::whereNotNull('employee_code')
            ->with(['designation', 'attendances' => function($q) use ($today) {
                $q->where('attendance_date', $today);
            }])
            ->limit(6)
            ->get();

        $todayAttendanceList = [];
        foreach ($usersList as $u) {
            $att = $u->attendances->first();
            $todayAttendanceList[] = [
                'name' => $u->name,
                'avatar' => $u->avatar,
                'designation' => $u->designation->name ?? 'Employee',
                'time' => $att && $att->check_in ? Carbon::parse($att->check_in)->format('h:i A') : '--',
                'status' => $att ? $att->status : 'absent',
            ];
        }

        $leaveSummary = [
            'pending' => LeaveRequest::where('status', 'pending')->count(),
            'approved' => LeaveRequest::where('status', 'approved')->whereYear('created_at', date('Y'))->count(),
            'rejected' => LeaveRequest::where('status', 'rejected')->whereYear('created_at', date('Y'))->count(),
            'on_leave' => LeaveRequest::where('status', 'approved')->where('from_date', '<=', $today)->where('to_date', '>=', $today)->count(),
        ];

        $approvalsSummary = [
            'leaves' => LeaveRequest::where('status', 'pending')->count(),
            'overtime' => OvertimeRequest::where('status', 'pending')->count(),
            'documents' => Document::where('is_folder', false)->count(),
        ];

        $totalPayrollAmount = User::whereNotNull('employee_code')->sum('salary');

        $upcomingHolidays = Holiday::where('holiday_date', '>=', $today)
            ->orderBy('holiday_date')
            ->limit(4)
            ->get(['id', 'name', 'holiday_date']);

        $attendanceRate = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100, 1) : 0;
        $aiInsights = [
            ['icon' => '⚡', 'text' => "Today's attendance rate is {$attendanceRate}% across all active departments.", 'class' => 'bg-indigo-50/70 border-indigo-100 text-indigo-900'],
            ['icon' => '⚠️', 'text' => "{$lateToday} employee(s) arrived after shift grace period today.", 'class' => 'bg-amber-50/70 border-amber-100 text-amber-900'],
            ['icon' => '📋', 'text' => "{$pendingApprovals} pending request(s) require management review.", 'class' => 'bg-purple-50/70 border-purple-100 text-purple-900'],
            ['icon' => '💳', 'text' => "Current monthly payroll commitment: ₹" . number_format($totalPayrollAmount, 2), 'class' => 'bg-emerald-50/70 border-emerald-100 text-emerald-900'],
        ];

        $leaveBalances = [];
        $recentAttendance = [];

        if ($user->employee_code) {
            $leaveBalances = LeaveBalance::where('user_id', $user->id)
                ->with('leaveType:id,name')
                ->get();

            $recentAttendance = Attendance::where('user_id', $user->id)
                ->latest('attendance_date')
                ->limit(5)
                ->get();
        }

        return Inertia::render('Dashboard', [
            'role' => $user->roles->first()?->name ?? 'employee',
            'geofencingEnabled' => $geofencingEnabled,
            'todaysAttendance' => $todaysAttendance,
            'todaysSessions' => $todaysSessions,
            'activeSession' => $activeSession,
            'totalWorkedHoursToday' => $totalWorkedHoursToday,
            'metrics' => [
                'totalEmployees' => $totalEmployees,
                'presentToday' => $presentToday,
                'onLeave' => $onLeave,
                'absentToday' => $absentToday,
                'lateToday' => $lateToday,
                'newJoiners' => $newJoiners,
                'todaysBirthdays' => $todaysBirthdays,
                'pendingApprovals' => $pendingApprovals,
                'totalPayrollAmount' => $totalPayrollAmount,
            ],
            'departmentsData' => $departmentsData,
            'todayAttendanceList' => $todayAttendanceList,
            'leaveSummary' => $leaveSummary,
            'approvalsSummary' => $approvalsSummary,
            'upcomingHolidays' => $upcomingHolidays,
            'aiInsights' => $aiInsights,
            'announcements' => Announcement::where('is_active', true)->latest()->get(),
            'leaveBalances' => $leaveBalances,
            'recentAttendance' => $recentAttendance,
        ]);
    }

    public function checkIn(Request $request)
    {
        $user = $request->user();

        if (!$user->employee_code || $user->hasRole('admin')) {
            return back()->with('error', 'Only employees can check in.');
        }

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        $geofencingEnabled = filter_var(Setting::getValue('geofencing_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
        if ($geofencingEnabled) {
            $officeLat = Setting::getValue('office_latitude');
            $officeLon = Setting::getValue('office_longitude');
            $officeRadius = (int) Setting::getValue('office_radius', 100);

            if (empty($officeLat) || empty($officeLon)) {
                return back()->with('error', 'Geo-Fencing is enabled, but office coordinates are not configured.');
            }

            if (is_null($latitude) || is_null($longitude)) {
                return back()->with('error', 'Location coordinates are required to check-in.');
            }

            $distance = $this->calculateDistance($latitude, $longitude, $officeLat, $officeLon);
            if ($distance > $officeRadius) {
                return back()->with('error', 'Check-in failed! You are outside the office boundary (Distance: ' . round($distance, 1) . 'm, Allowed: ' . $officeRadius . 'm).');
            }
        }

        $today = Carbon::today();
        $shift = $user->shift ?? ($user->shift_id ? Shift::find($user->shift_id) : Shift::getDefault());
        $weekOffs = ($shift && is_array($shift->week_offs) && !empty($shift->week_offs))
            ? $shift->week_offs
            : ['Sunday'];

        if (in_array($today->format('l'), $weekOffs, true)) {
            return back()->with('warning', 'Today is a week-off for your shift. Check-in is not required.');
        }

        if (Holiday::whereDate('holiday_date', $today)->exists()) {
            return back()->with('warning', 'Today is an official holiday. Check-in is not required.');
        }

        $activeSession = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->whereNull('check_out')
            ->first();

        if ($activeSession) {
            return back()->with('info', 'You are currently checked in (Session open).');
        }

        Attendance::create([
            'user_id' => $user->id,
            'attendance_date' => $today,
            'check_in' => Carbon::now()->format('H:i'),
            'status' => 'present',
            'source' => 'self/web',
        ]);

        return back()->with('success', 'Checked in successfully!');
    }

    public function checkOut(Request $request)
    {
        $today = Carbon::today();
        $user = $request->user();

        $activeSession = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->whereNull('check_out')
            ->latest('id')
            ->first();

        if (!$activeSession) {
            return back()->with('warning', 'No open check-in session found to check out.');
        }

        $checkOutTime = Carbon::now();
        $checkInTime = Carbon::parse(
            $activeSession->attendance_date->format('Y-m-d') . ' ' . $activeSession->check_in
        );

        $hours = $checkInTime->floatDiffInHours($checkOutTime);

        $activeSession->update([
            'check_out' => $checkOutTime->format('H:i'),
            'working_hours' => number_format($hours, 2),
            'status' => 'present',
        ]);

        $totalDailyHours = (float) Attendance::where('user_id', $user->id)->whereDate('attendance_date', $today)->sum('working_hours');
        $overallStatus = AttendanceRules::statusFromHours($totalDailyHours);
        Attendance::where('user_id', $user->id)->whereDate('attendance_date', $today)->update(['status' => $overallStatus]);

        return back()->with('success', 'Session checked out! Total worked today: ' . number_format($totalDailyHours, 2) . ' hrs');
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }
}
