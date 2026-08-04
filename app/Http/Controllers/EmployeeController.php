<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $selectedDepartment = $request->input('department', '');
        $selectedDesignation = $request->input('designation', '');
        $filter = $request->input('filter', 'all');

        $query = User::whereNotNull('employee_code')
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'admin'))
            ->with(['department', 'designation', 'shift', 'roles', 'manager'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('department', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('designation', fn ($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($selectedDepartment) {
            $query->where('department_id', $selectedDepartment);
        }

        if ($selectedDesignation) {
            $query->where('designation_id', $selectedDesignation);
        }

        if ($filter === 'active') {
            $query->where('status', '1');
        } elseif ($filter === 'inactive') {
            $query->where('status', '0');
        } elseif ($filter === 'deleted' || $filter === 'terminated') {
            $query->onlyTrashed();
        }

        $baseQuery = User::whereNotNull('employee_code')
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'admin'));

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('status', '1')->count(),
            'inactive' => (clone $baseQuery)->where('status', '0')->count(),
            'deleted' => User::onlyTrashed()->whereDoesntHave('roles', fn ($q) => $q->where('name', 'admin'))->count(),
        ];

        return Inertia::render('Employees/Index', [
            'employees' => $query->paginate(10)->withQueryString(),
            'filters' => [
                'search' => $search,
                'department' => $selectedDepartment,
                'designation' => $selectedDesignation,
                'filter' => $filter,
            ],
            'counts' => $counts,
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'managers' => User::whereNotNull('employee_code')->select('id', 'name', 'employee_code')->get(),
            'roles' => Role::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Employees/Form', [
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'managers' => User::whereNotNull('employee_code')->select('id', 'name', 'employee_code')->get(),
            'roles' => Role::all(),
            'nextEmployeeCode' => User::generateNextEmployeeCode(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'employee_code' => 'nullable|string|unique:users,employee_code',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'manager_id' => 'nullable|exists:users,id',
            'role' => 'nullable|string|exists:roles,name',
            'joining_date' => 'nullable|date',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            'marital_status' => 'nullable|string|in:single,married,divorced,widowed',
            'employment_type' => 'nullable|string|in:full-time,part-time,contract,intern',
            'salary' => 'nullable|numeric|min:0',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_account_number' => 'nullable|string',
            'bank_ifsc' => 'nullable|string',
            'pan_number' => 'nullable|string',
            'uan_number' => 'nullable|string',
            'esi_number' => 'nullable|string',
            'status' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $role = $validated['role'] ?? 'employee';
        unset($validated['role']);

        $user = User::create($validated);
        $user->assignRole($role);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully!');
    }

    public function edit(User $employee)
    {
        $employee->load(['roles', 'department', 'designation', 'shift', 'manager']);

        return Inertia::render('Employees/Form', [
            'employee' => $employee,
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'managers' => User::whereNotNull('employee_code')->where('id', '!=', $employee->id)->select('id', 'name', 'employee_code')->get(),
            'roles' => Role::all(),
        ]);
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($employee->id)],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'manager_id' => 'nullable|exists:users,id',
            'role' => 'nullable|string|exists:roles,name',
            'joining_date' => 'nullable|date',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            'marital_status' => 'nullable|string|in:single,married,divorced,widowed',
            'employment_type' => 'nullable|string|in:full-time,part-time,contract,intern',
            'salary' => 'nullable|numeric|min:0',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_account_number' => 'nullable|string',
            'bank_ifsc' => 'nullable|string',
            'pan_number' => 'nullable|string',
            'uan_number' => 'nullable|string',
            'esi_number' => 'nullable|string',
            'status' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if (isset($validated['role'])) {
            $employee->syncRoles([$validated['role']]);
            unset($validated['role']);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }

    public function destroy(User $employee)
    {
        $employee->delete();
        return back()->with('success', 'Employee deleted successfully!');
    }

    public function toggleStatus(User $employee)
    {
        $employee->status = !$employee->status;
        $employee->save();

        return back()->with('success', 'Employee status updated successfully!');
    }
}
