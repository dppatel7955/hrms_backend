<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeApiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $departmentId = $request->input('department_id', '');

        $query = User::whereNotNull('employee_code')
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'admin'))
            ->with(['department', 'designation', 'shift', 'manager', 'roles'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        return response()->json([
            'success' => true,
            'data' => $query->paginate($request->input('per_page', 15)),
        ]);
    }

    public function show(User $employee)
    {
        $employee->load(['department', 'designation', 'shift', 'manager', 'roles', 'leaveBalances', 'salaryStructures']);

        return response()->json([
            'success' => true,
            'data' => $employee,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'salary' => 'nullable|numeric',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $employee = User::create($validated);
        $employee->assignRole('employee');

        return response()->json([
            'success' => true,
            'message' => 'Employee created successfully.',
            'data' => $employee,
        ], 201);
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($employee->id)],
            'phone' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'salary' => 'nullable|numeric',
        ]);

        $employee->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Employee updated successfully.',
            'data' => $employee,
        ]);
    }

    public function destroy(User $employee)
    {
        $employee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully.',
        ]);
    }
}
