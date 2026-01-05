<?php

namespace App\Http\Controllers;

use App\Models\ReturnRecord;
use App\Models\InventoryItem;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = ReturnRecord::with(['inventoryItem', 'user'])->latest()->paginate(10);
        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        $items = InventoryItem::all();
        return view('returns.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
            'comments' => 'nullable|string',
        ]);

        ReturnRecord::create([
            'inventory_item_id' => $validated['inventory_item_id'],
            'user_id' => Auth::id(),
            'quantity' => $validated['quantity'],
            'reason' => $validated['reason'],
            'comments' => $validated['comments'],
            'status' => 'pending',
        ]);

        return redirect()->route('returns.index')->with('success', 'Return request submitted successfully.');
    }

    public function approve($id)
    {
        $return = ReturnRecord::findOrFail($id);
        
        if ($return->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        // Add stock back to inventory
        $item = $return->inventoryItem;
        $item->quantity += $return->quantity;
        $item->save();

        // Log transaction
        StockTransaction::create([
            'inventory_item_id' => $item->id,
            'transaction_type' => 'adjustment', // Or 'return' if added to enum
            'quantity' => $return->quantity,
            'type' => 'in',
            'user_id' => Auth::id(),
            'notes' => 'Return Approved: ' . $return->reason,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $return->update([
            'status' => 'approved',
            'action_date' => now(),
            'action_by' => Auth::user()->name,
        ]);

        return back()->with('success', 'Return request approved and stock updated.');
    }

    public function reject($id)
    {
        $return = ReturnRecord::findOrFail($id);
        
        if ($return->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $return->update([
            'status' => 'rejected',
            'action_date' => now(),
            'action_by' => Auth::user()->name,
        ]);

        return back()->with('success', 'Return request rejected.');
    }
}
