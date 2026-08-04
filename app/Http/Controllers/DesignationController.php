<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DesignationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');

        $designations = Designation::withCount('users')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return Inertia::render('Designations/Index', [
            'designations' => $designations,
            'filters' => ['search' => $search],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:designations,name',
            'description' => 'nullable|string',
        ]);

        Designation::create($validated);
        return back()->with('success', 'Designation created successfully!');
    }

    public function update(Request $request, Designation $designation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:designations,name,' . $designation->id,
            'description' => 'nullable|string',
        ]);

        $designation->update($validated);
        return back()->with('success', 'Designation updated successfully!');
    }

    public function destroy(Designation $designation)
    {
        if ($designation->users()->count() > 0) {
            return back()->with('error', 'Cannot delete designation assigned to employees.');
        }

        $designation->delete();
        return back()->with('success', 'Designation deleted successfully!');
    }
}
