<?php

namespace App\Http\Controllers;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Department;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class LeaveController extends Controller
{
    public function requests(Request $request)
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');
        $leaveType = $request->input('leave_type', '');
        $department = $request->input('department', '');

        $query = LeaveRequest::whereHas('user', fn ($q) => $q->whereDoesntHave('roles', fn ($r) => $r->where('name', 'admin')))->with(['user.department', 'user.designation', 'leaveType', 'approver'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($leaveType, fn($q) => $q->where('leave_type_id', $leaveType))
            ->when($department, fn($q) => $q->whereHas('user', fn($u) => $u->where('department_id', $department)))
            ->when($search, function($q) use ($search) {
                $q->where(function($sub) use ($search) {
                    $sub->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('leaveType', fn($lt) => $lt->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest();

        return Inertia::render('Leave/Requests', [
            'requests' => $query->paginate(10)->withQueryString(),
            'filters' => [
                'search' => $search,
                'status' => $status,
                'leave_type' => $leaveType,
                'department' => $department,
            ],
            'leaveTypes' => LeaveType::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function approve(LeaveRequest $leaveRequest)
    {
        try {
            DB::transaction(function () use ($leaveRequest) {
                $request = LeaveRequest::whereKey($leaveRequest->id)->lockForUpdate()->first();

                if (!$request || $request->status !== 'pending') {
                    throw new \RuntimeException('Leave request cannot be approved.');
                }

                $year = Carbon::parse($request->from_date)->year;

                $balance = LeaveBalance::where('user_id', $request->user_id)
                    ->where('leave_type_id', $request->leave_type_id)
                    ->where('year', $year)
                    ->lockForUpdate()
                    ->first();

                if (!$balance) {
                    throw new \RuntimeException('No leave balance record found for this employee.');
                }

                if ($balance->balance < $request->total_days) {
                    throw new \RuntimeException('Insufficient leave balance.');
                }

                $balance->decrement('balance', $request->total_days);

                $request->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                ]);

                if ($request->user) {
                    $request->user->notify(new GeneralNotification([
                        'title' => 'Leave Approved',
                        'message' => 'Your leave request for ' . $request->leaveType->name . ' has been approved.',
                        'icon' => 'check',
                        'type' => 'success',
                        'action_url' => route('leave.apply'),
                    ]));
                }
            });

            return back()->with('success', 'Leave request approved successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(LeaveRequest $leaveRequest)
    {
        try {
            DB::transaction(function () use ($leaveRequest) {
                $request = LeaveRequest::whereKey($leaveRequest->id)->lockForUpdate()->first();

                if (!$request || $request->status !== 'pending') {
                    throw new \RuntimeException('Leave request cannot be rejected.');
                }

                $request->update([
                    'status' => 'rejected',
                    'approved_by' => Auth::id(),
                ]);

                if ($request->user) {
                    $request->user->notify(new GeneralNotification([
                        'title' => 'Leave Rejected',
                        'message' => 'Your leave request for ' . $request->leaveType->name . ' has been rejected.',
                        'icon' => 'bell',
                        'type' => 'error',
                        'action_url' => route('leave.apply'),
                    ]));
                }
            });

            return back()->with('success', 'Leave request rejected.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function types()
    {
        return Inertia::render('Leave/Types', [
            'leaveTypes' => LeaveType::orderBy('name')->get(),
        ]);
    }

    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name',
            'code' => 'required|string|max:50|unique:leave_types,code',
            'max_per_year' => 'required|numeric|min:0',
        ]);

        LeaveType::create($validated);
        return back()->with('success', 'Leave Type created successfully!');
    }

    public function updateType(Request $request, LeaveType $type)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name,' . $type->id,
            'code' => 'required|string|max:50|unique:leave_types,code,' . $type->id,
            'max_per_year' => 'required|numeric|min:0',
        ]);

        $type->update($validated);
        return back()->with('success', 'Leave Type updated successfully!');
    }

    public function destroyType(LeaveType $type)
    {
        $type->delete();
        return back()->with('success', 'Leave Type deleted successfully!');
    }

    public function balances(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $search = $request->input('search', '');

        $query = User::whereNotNull('employee_code')
            ->whereDoesntHave('roles', fn($q) => $q->where('name', 'admin'))
            ->with(['leaveBalances' => fn($b) => $b->where('year', $year)->with('leaveType')])
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('employee_code', 'like', "%{$search}%"))
            ->orderBy('name');

        return Inertia::render('Leave/Balances', [
            'users' => $query->paginate(10)->withQueryString(),
            'year' => (int)$year,
            'leaveTypes' => LeaveType::orderBy('name')->get(),
            'filters' => ['search' => $search, 'year' => $year],
        ]);
    }

    public function apply()
    {
        $user = Auth::user();
        $year = date('Y');

        $leaveTypes = LeaveType::all();
        $balances = LeaveBalance::where('user_id', $user->id)
            ->where('year', $year)
            ->pluck('balance', 'leave_type_id');

        $myRequests = LeaveRequest::where('user_id', $user->id)
            ->with('leaveType')
            ->latest()
            ->paginate(10);

        return Inertia::render('Leave/Apply', [
            'leaveTypes' => $leaveTypes,
            'balances' => $balances,
            'myRequests' => $myRequests,
        ]);
    }

    public function storeRequest(Request $request)
    {
        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $fromDate = Carbon::parse($validated['from_date']);
        $toDate = Carbon::parse($validated['to_date']);
        $totalDays = $fromDate->diffInDays($toDate) + 1;

        $year = $fromDate->year;
        $balance = LeaveBalance::where('user_id', $user->id)
            ->where('leave_type_id', $validated['leave_type_id'])
            ->where('year', $year)
            ->first();

        if (!$balance || $balance->balance < $totalDays) {
            return back()->with('error', 'Insufficient leave balance for this request.');
        }

        LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type_id' => $validated['leave_type_id'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Leave request submitted successfully!');
    }
}
