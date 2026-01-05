<?php

namespace App\Http\Controllers;

use App\Models\SupplierRating;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierRatingController extends Controller
{
    public function list()
    {
        $suppliers = User::where('role', 'supplier')
            ->withCount('ratings')
            ->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function index($supplierId)
    {
        $supplier = User::where('role', 'supplier')->findOrFail($supplierId);
        $ratings = SupplierRating::with('rater')
            ->where('supplier_id', $supplierId)
            ->latest()
            ->paginate(10);
            
        return view('suppliers.ratings', compact('supplier', 'ratings'));
    }

    public function store(Request $request, $supplierId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        SupplierRating::updateOrCreate(
            ['supplier_id' => $supplierId, 'rater_id' => Auth::id()],
            ['rating' => $request->rating, 'feedback' => $request->feedback]
        );

        return back()->with('success', 'Thank you for your feedback!');
    }
}
