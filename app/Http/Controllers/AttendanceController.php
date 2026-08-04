<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\User;
use App\Support\AttendanceRules;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $dateFilter = $request->input('date', date('Y-m-d'));
        $selectedDepartment = $request->input('department', '');
        $selectedStatus = $request->input('status', '');

        $query = Attendance::whereHas('user', fn ($q) => $q->whereDoesntHave('roles', fn ($r) => $r->where('name', 'admin')))->with([
            'user:id,name,employee_code,department_id,designation_id',
            'user.department:id,name',
            'user.designation:id,name',
        ])
            ->latest('attendance_date');

        if ($dateFilter) {
            $query->whereDate('attendance_date', $dateFilter);
        }

        if ($selectedDepartment) {
            $query->whereHas('user', function ($q) use ($selectedDepartment) {
                $q->where('department_id', $selectedDepartment);
            });
        }

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Attendance/Index', [
            'attendances' => $query->paginate(10)->withQueryString(),
            'filters' => [
                'search' => $search,
                'date' => $dateFilter,
                'department' => $selectedDepartment,
                'status' => $selectedStatus,
            ],
            'departments' => Department::orderBy('name')->get(),
            'employees' => User::whereNotNull('employee_code')->select('id', 'name', 'employee_code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'attendance_date' => 'required|date',
            'check_in' => 'required|string',
            'check_out' => 'nullable|string',
            'status' => 'required|string|in:present,late,half-day,absent,on-leave',
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'] ?? null;
        $workingHours = 0;

        if ($checkIn && $checkOut) {
            $inTime = Carbon::parse($validated['attendance_date'] . ' ' . $checkIn);
            $outTime = Carbon::parse($validated['attendance_date'] . ' ' . $checkOut);
            $workingHours = number_format($inTime->floatDiffInHours($outTime), 2);
        }

        Attendance::create([
            'user_id' => $validated['user_id'],
            'attendance_date' => $validated['attendance_date'],
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'working_hours' => $workingHours,
            'status' => $validated['status'],
            'source' => 'admin/manual',
        ]);

        return back()->with('success', 'Attendance record added successfully!');
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'check_in' => 'required|string',
            'check_out' => 'nullable|string',
            'status' => 'required|string|in:present,late,half-day,absent,on-leave',
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'] ?? null;
        $workingHours = $attendance->working_hours;

        if ($checkIn && $checkOut) {
            $inTime = Carbon::parse($attendance->attendance_date->format('Y-m-d') . ' ' . $checkIn);
            $outTime = Carbon::parse($attendance->attendance_date->format('Y-m-d') . ' ' . $checkOut);
            $workingHours = number_format($inTime->floatDiffInHours($outTime), 2);
        }

        $attendance->update([
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'working_hours' => $workingHours,
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Attendance record updated successfully!');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return back()->with('success', 'Attendance record deleted successfully!');
    }

    public function myAttendance(Request $request)
    {
        $user = $request->user();
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->orderBy('attendance_date', 'desc')
            ->get();

        $stats = [
            'present' => (clone $attendances)->where('status', 'present')->count(),
            'late' => (clone $attendances)->where('status', 'late')->count(),
            'half_day' => (clone $attendances)->where('status', 'half-day')->count(),
            'absent' => (clone $attendances)->where('status', 'absent')->count(),
            'total_hours' => round((clone $attendances)->sum('working_hours'), 2),
        ];

        return Inertia::render('Attendance/MyAttendance', [
            'attendances' => $attendances,
            'stats' => $stats,
            'month' => (int)$month,
            'year' => (int)$year,
        ]);
    }
}
