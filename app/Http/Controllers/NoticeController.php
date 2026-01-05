<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::with('creator')->latest()->paginate(10);
        return view('notices.index', compact('notices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:notice,task',
            'priority' => 'required|in:low,medium,high',
            'target_role' => 'required|in:all,admin,staff',
            'due_date' => 'nullable|date',
        ]);

        $validated['created_by'] = Auth::id();

        Notice::create($validated);

        return back()->with('success', 'Notice/Task created successfully.');
    }

    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:notice,task',
            'priority' => 'required|in:low,medium,high',
            'target_role' => 'required|in:all,admin,staff',
            'due_date' => 'nullable|date',
            'is_active' => 'required|boolean',
        ]);

        $notice->update($validated);

        return back()->with('success', 'Notice/Task updated successfully.');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        return back()->with('success', 'Notice/Task deleted successfully.');
    }

    public function toggleStatus(Notice $notice)
    {
        $notice->update(['is_active' => !$notice->is_active]);
        return back()->with('success', 'Status updated.');
    }
}
