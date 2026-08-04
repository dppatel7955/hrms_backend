<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Shift;
use App\Models\Holiday;
use Illuminate\Http\Request;

class MasterApiController extends Controller
{
    public function departments()
    {
        return response()->json([
            'success' => true,
            'data' => Department::withCount('users')->orderBy('name')->get(),
        ]);
    }

    public function designations()
    {
        return response()->json([
            'success' => true,
            'data' => Designation::withCount('users')->orderBy('name')->get(),
        ]);
    }

    public function shifts()
    {
        return response()->json([
            'success' => true,
            'data' => Shift::orderBy('name')->get(),
        ]);
    }

    public function holidays(Request $request)
    {
        $year = $request->input('year', date('Y'));
        return response()->json([
            'success' => true,
            'data' => Holiday::whereYear('holiday_date', $year)->orderBy('holiday_date')->get(),
        ]);
    }
}
