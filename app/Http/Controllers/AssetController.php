<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');

        $assets = Asset::with(['assignments.user'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('asset_code', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10);

        return Inertia::render('Assets/Index', [
            'assets' => $assets,
            'filters' => ['search' => $search, 'status' => $status],
            'employees' => User::whereNotNull('employee_code')->select('id', 'name', 'employee_code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'asset_code' => 'required|string|unique:assets,asset_code',
            'category' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'warranty_until' => 'nullable|date',
            'status' => 'required|string|in:available,assigned,under_repair,retired',
            'notes' => 'nullable|string',
        ]);

        Asset::create($validated);

        return back()->with('success', 'Asset added successfully!');
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'asset_code' => 'required|string|unique:assets,asset_code,' . $asset->id,
            'category' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'warranty_until' => 'nullable|date',
            'status' => 'required|string|in:available,assigned,under_repair,retired',
            'notes' => 'nullable|string',
        ]);

        $asset->update($validated);

        return back()->with('success', 'Asset updated successfully!');
    }

    public function assign(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'assigned_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        AssetAssignment::create([
            'asset_id' => $asset->id,
            'user_id' => $validated['user_id'],
            'assigned_date' => $validated['assigned_date'],
            'notes' => $validated['notes'],
        ]);

        $asset->update(['status' => 'assigned']);

        return back()->with('success', 'Asset assigned successfully!');
    }

    public function returnAsset(Request $request, AssetAssignment $assignment)
    {
        $assignment->update([
            'returned_date' => date('Y-m-d'),
        ]);

        $assignment->asset->update(['status' => 'available']);

        return back()->with('success', 'Asset returned successfully!');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return back()->with('success', 'Asset deleted successfully!');
    }
}
