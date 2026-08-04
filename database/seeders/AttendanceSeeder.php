<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\OvertimeRequest;
use App\Models\User;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        $employees = User::all();
        $months = [
            Carbon::now()->subMonth()->startOfMonth(), // Last month
            Carbon::now()->startOfMonth(),             // This month
        ];

        // Ensure we have at least one leave type
        $leaveType = \App\Models\LeaveType::first() ?? \App\Models\LeaveType::create(['name' => 'Casual Leave', 'max_per_year' => 12]);
        $weekOffs = json_decode(Setting::getValue('week_offs', json_encode(['Sunday'])), true);

        foreach ($months as $month) {
            $daysInMonth = $month->daysInMonth;
            
            foreach ($employees as $employee) {
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $date = $month->copy()->day($day);

                    // Skip Weekoffs from settings
                    if (in_array($date->format('l'), $weekOffs)) {
                        continue;
                    }

                    // Do not seed future dates
                    if ($date->isFuture()) {
                        continue;
                    }

                    $rand = rand(1, 100);

                    if ($rand <= 75) { // 75% Present
                        $anomalyRand = rand(1, 100);

                        if ($anomalyRand <= 15) {
                            // Late Check-in (15% of present)
                            $checkIn = '09:' . str_pad(rand(16, 55), 2, '0', STR_PAD_LEFT) . ':00';
                            $checkOut = '18:00:00';
                            $workingHours = 8.5;
                            $status = 'present';
                        } elseif ($anomalyRand <= 25) {
                            // Missing Checkout (10% of present)
                            $checkIn = '09:00:00';
                            $checkOut = null;
                            $workingHours = null;
                            $status = 'present';
                        } elseif ($anomalyRand <= 35) {
                            // Low Productivity (10% of present)
                            $checkIn = '09:00:00';
                            $checkOut = '14:30:00';
                            $workingHours = 5.5;
                            $status = 'half-day';
                        } elseif ($anomalyRand <= 50) {
                            // Overtime (15% of present)
                            $checkIn = '09:00:00';
                            $checkOut = rand(19, 21) . ':' . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT) . ':00';
                            $workingHours = rand(10, 12);
                            $status = 'present';
                        } else {
                            // Normal
                            $checkIn = '09:00:00';
                            $checkOut = '18:00:00';
                            $workingHours = 9.0;
                            $status = 'present';
                        }

                        Attendance::updateOrCreate(
                            ['user_id' => $employee->id, 'attendance_date' => $date->format('Y-m-d')],
                            [
                                'check_in' => $checkIn,
                                'check_out' => $checkOut,
                                'working_hours' => $workingHours,
                                'status' => $status,
                                'source' => 'scanner'
                            ]
                        );

                        // Cleanup stray leave requests
                        \App\Models\LeaveRequest::where('user_id', $employee->id)
                            ->where('from_date', $date->format('Y-m-d'))
                            ->delete();

                    } elseif ($rand <= 90) { // 15% On Leave
                        Attendance::where('user_id', $employee->id)
                            ->where('attendance_date', $date->format('Y-m-d'))
                            ->delete();

                        \App\Models\LeaveRequest::updateOrCreate(
                            [
                                'user_id' => $employee->id,
                                'from_date' => $date->format('Y-m-d'),
                                'to_date' => $date->format('Y-m-d'),
                            ],
                            [
                                'leave_type_id' => $leaveType->id,
                                'total_days' => 1,
                                'reason' => 'Simulated Leave',
                                'status' => 'Approved',
                            ]
                        );
                    } else { // 10% Absent
                        Attendance::where('user_id', $employee->id)
                            ->where('attendance_date', $date->format('Y-m-d'))
                            ->delete();

                        \App\Models\LeaveRequest::where('user_id', $employee->id)
                            ->where('from_date', $date->format('Y-m-d'))
                            ->delete();
                    }
                }
            }
        }
    }
}
