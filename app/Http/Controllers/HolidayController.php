<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HolidayController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $search = $request->input('search', '');

        $holidays = Holiday::whereYear('holiday_date', $year)
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('holiday_date', 'asc')
            ->get();

        return Inertia::render('Holidays/Index', [
            'holidays' => $holidays,
            'year' => (int)$year,
            'filters' => ['search' => $search, 'year' => $year],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'holiday_date' => 'required|date|unique:holidays,holiday_date',
            'type' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Holiday::create($validated);
        return back()->with('success', 'Holiday added successfully!');
    }

    public function update(Request $request, Holiday $holiday)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'holiday_date' => 'required|date|unique:holidays,holiday_date,' . $holiday->id,
            'type' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $holiday->update($validated);
        return back()->with('success', 'Holiday updated successfully!');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();
        return back()->with('success', 'Holiday deleted successfully!');
    }
}
