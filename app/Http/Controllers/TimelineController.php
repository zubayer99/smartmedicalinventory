<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use Illuminate\Http\Request;

class TimelineController extends Controller
{
    public function index()
    {
        return view('timeline.index');
    }

    public function feed()
    {
        $transactions = StockTransaction::with('inventoryItem')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($transaction) {
                // Determine color based on type
                $color = match ($transaction->type) {
                    'in' => '#10B981', // Green
                    'out' => '#EF4444', // Red
                    default => '#3B82F6', // Blue
                };

                return [
                    'id' => $transaction->id,
                    'title' => ($transaction->type === 'in' ? '+' : '-') . $transaction->quantity . ' ' . $transaction->inventoryItem->name,
                    'start' => $transaction->created_at->toIso8601String(),
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                    'extendedProps' => [
                        'type' => ucfirst($transaction->transaction_type),
                        'user' => $transaction->user ? $transaction->user->name : 'System',
                        'notes' => $transaction->notes,
                    ]
                ];
            });

        return response()->json($transactions);
    }
}
