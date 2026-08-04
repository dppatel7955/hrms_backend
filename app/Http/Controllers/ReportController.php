<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\SalaryStructure;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $totalEmployees = User::whereNotNull('employee_code')->count();
        $totalAttendance = Attendance::whereMonth('attendance_date', $month)->whereYear('attendance_date', $year)->count();
        $totalLeaves = LeaveRequest::where('status', 'approved')->whereMonth('from_date', $month)->whereYear('from_date', $year)->sum('total_days');
        $totalPayroll = SalaryStructure::where('salary_month', "{$year}-{$month}")->sum('net_salary');

        return Inertia::render('Reports/Index', [
            'month' => (int)$month,
            'year' => (int)$year,
            'summary' => [
                'totalEmployees' => $totalEmployees,
                'totalAttendance' => $totalAttendance,
                'totalLeaves' => $totalLeaves,
                'totalPayroll' => $totalPayroll,
            ],
        ]);
    }
}
