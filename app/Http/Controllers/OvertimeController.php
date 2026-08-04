<?php

namespace App\Http\Controllers;

use App\Models\OvertimeRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class OvertimeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');

        $query = OvertimeRequest::with(['user.department', 'approver'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, fn($q) => $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%")))
            ->latest();

        return Inertia::render('Overtime/Index', [
            'requests' => $query->paginate(10)->withQueryString(),
            'filters' => ['search' => $search, 'status' => $status],
        ]);
    }

    public function myRequests(Request $request)
    {
        $user = Auth::user();
        $requests = OvertimeRequest::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return Inertia::render('Overtime/MyRequests', [
            'requests' => $requests,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'overtime_date' => 'required|date',
            'hours' => 'required|numeric|min:0.5|max:24',
            'reason' => 'required|string|max:1000',
        ]);

        OvertimeRequest::create([
            'user_id' => Auth::id(),
            'overtime_date' => $validated['overtime_date'],
            'hours' => $validated['hours'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Overtime request submitted successfully!');
    }

    public function approve(OvertimeRequest $overtimeRequest)
    {
        $overtimeRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Overtime request approved!');
    }

    public function reject(OvertimeRequest $overtimeRequest)
    {
        $overtimeRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Overtime request rejected.');
    }
}
