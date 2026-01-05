<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index()
    {
        // Get list of users the current user has conversed with
        $userId = Auth::id();
        
        $conversations = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->select(DB::raw('CASE WHEN sender_id = ' . $userId . ' THEN receiver_id ELSE sender_id END as contact_id'))
            ->distinct()
            ->get();

        $contacts = User::whereIn('id', $conversations->pluck('contact_id'))
            ->where('id', '!=', $userId)
            ->get();

        // Also suggest all users if no conversations exist
        $allUsers = User::where('id', '!=', $userId)->get();

        return view('messages.index', compact('contacts', 'allUsers'));
    }

    public function show($id)
    {
        $userId = Auth::id();
        $contact = User::findOrFail($id);

        $messages = Message::where(function($q) use ($userId, $id) {
            $q->where('sender_id', $userId)->where('receiver_id', $id);
        })->orWhere(function($q) use ($userId, $id) {
            $q->where('sender_id', $id)->where('receiver_id', $userId);
        })->orderBy('created_at', 'asc')->get();

        // Mark as read
        Message::where('sender_id', $id)->where('receiver_id', $userId)->update(['is_read' => true]);

        return view('messages.show', compact('contact', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Message sent.');
    }

    // For Alpine.js polling
    public function getNewMessages($contactId)
    {
        $userId = Auth::id();
        $messages = Message::where('sender_id', $contactId)
            ->where('receiver_id', $userId)
            ->unread()
            ->get();

        if ($messages->count() > 0) {
            Message::whereIn('id', $messages->pluck('id'))->update(['is_read' => true]);
        }

        return response()->json($messages);
    }
}
