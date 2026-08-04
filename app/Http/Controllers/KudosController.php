<?php

namespace App\Http\Controllers;

use App\Models\Kudos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class KudosController extends Controller
{
    public function index()
    {
        $kudos = Kudos::with(['sender', 'receiver'])
            ->latest()
            ->paginate(10);

        return Inertia::render('Kudos/Index', [
            'kudos' => $kudos,
            'employees' => User::whereNotNull('employee_code')
                ->where('id', '!=', Auth::id())
                ->select('id', 'name', 'employee_code')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id|different:' . Auth::id(),
            'category' => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        Kudos::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $validated['receiver_id'],
            'category' => $validated['category'],
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Kudos sent successfully! 🎉');
    }
}
