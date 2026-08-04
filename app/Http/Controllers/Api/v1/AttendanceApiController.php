<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $date = $request->input('date', date('Y-m-d'));

        $query = Attendance::with('user:id,name,employee_code')
            ->latest('attendance_date');

        if (!$user->can('manage attendance')) {
            $query->where('user_id', $user->id);
        }

        if ($date) {
            $query->whereDate('attendance_date', $date);
        }

        return response()->json([
            'success' => true,
            'data' => $query->paginate($request->input('per_page', 15)),
        ]);
    }
}
