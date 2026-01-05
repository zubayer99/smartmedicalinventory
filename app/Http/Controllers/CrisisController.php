<?php

namespace App\Http\Controllers;

use App\Models\CrisisEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CrisisController extends Controller
{
    public function index()
    {
        $activeEvents = CrisisEvent::active()->latest()->get();
        $history = CrisisEvent::where('status', 'resolved')->latest()->paginate(5);
        
        return view('crisis.index', compact('activeEvents', 'history'));
    }

    public function create()
    {
        return view('crisis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'severity' => 'required|in:low,medium,high,critical',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        CrisisEvent::create([
            'title' => $validated['title'],
            'severity' => $validated['severity'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'status' => 'active',
            'reported_by' => Auth::id(),
        ]);

        return redirect()->route('crisis.index')->with('success', 'Emergency reported successfully. All relevant staff notified.');
    }

    public function resolve($id)
    {
        $event = CrisisEvent::findOrFail($id);
        $event->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Crisis marked as resolved.');
    }
}
