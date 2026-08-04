<?php

namespace App\Http\Controllers;

use App\Models\SalaryStructure;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $search = $request->input('search', '');
        $month = $request->input('month', '');

        $query = SalaryStructure::whereHas('user', fn ($q) => $q->whereDoesntHave('roles', fn ($r) => $r->where('name', 'admin')))
            ->with(['user.department', 'user.designation'])
            ->latest();

        if (!$user->can('manage salary')) {
            $query->where('user_id', $user->id);
        }

        if ($search) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('employee_code', 'like', "%{$search}%"));
        }

        if ($month) {
            $query->where('salary_month', $month);
        }

        return Inertia::render('Salary/Index', [
            'salaries' => $query->paginate(10)->withQueryString(),
            'filters' => ['search' => $search, 'month' => $month],
            'employees' => User::whereNotNull('employee_code')->select('id', 'name', 'employee_code', 'salary')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Salary/Form', [
            'employees' => User::whereNotNull('employee_code')->with('department', 'designation')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'salary_month' => 'required|string',
            'base_salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'deduction' => 'nullable|numeric|min:0',
            'pf_deduction' => 'nullable|numeric|min:0',
            'esi_deduction' => 'nullable|numeric|min:0',
            'tds_deduction' => 'nullable|numeric|min:0',
            'overtime_pay' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        SalaryStructure::create($validated);

        return redirect()->route('salary.list')->with('success', 'Salary record created successfully!');
    }

    public function edit(SalaryStructure $salary)
    {
        $salary->load('user');
        return Inertia::render('Salary/Form', [
            'salary' => $salary,
            'employees' => User::whereNotNull('employee_code')->with('department', 'designation')->get(),
        ]);
    }

    public function update(Request $request, SalaryStructure $salary)
    {
        $validated = $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'deduction' => 'nullable|numeric|min:0',
            'pf_deduction' => 'nullable|numeric|min:0',
            'esi_deduction' => 'nullable|numeric|min:0',
            'tds_deduction' => 'nullable|numeric|min:0',
            'overtime_pay' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $salary->update($validated);

        return redirect()->route('salary.list')->with('success', 'Salary record updated successfully!');
    }

    public function destroy(SalaryStructure $salary)
    {
        $salary->delete();
        return back()->with('success', 'Salary record deleted successfully!');
    }

    public function download(SalaryStructure $salary)
    {
        if (!auth()->user()->can('manage salary') && auth()->id() !== $salary->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $salary->load('user.department', 'user.designation');
        
        $pdf = Pdf::loadView('salary-pdf', compact('salary'));
        
        $filename = 'Payslip_' . str_replace(' ', '_', $salary->user->name) . '_' . Carbon::parse($salary->salary_month)->format('M_Y') . '.pdf';
        
        return $pdf->download($filename);
    }
}
