<?php

namespace App\Http\Controllers;

use App\Models\BloodBag;
use App\Models\BloodDonor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BloodBankController extends Controller
{
    // Dashboard
    public function index()
    {
        // Stock Levels
        $stock = BloodBag::available()
            ->select('blood_group', DB::raw('count(*) as count'))
            ->groupBy('blood_group')
            ->pluck('count', 'blood_group')
            ->toArray();
        
        // Ensure all groups are represented
        $allGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $stockLevels = [];
        foreach ($allGroups as $group) {
            $stockLevels[$group] = $stock[$group] ?? 0;
        }

        $totalDonors = BloodDonor::count();
        $totalBags = BloodBag::available()->count();
        $expiringBags = BloodBag::available()
            ->whereDate('expiry_date', '<=', now()->addDays(7))
            ->count();

        return view('blood.index', compact('stockLevels', 'totalDonors', 'totalBags', 'expiringBags'));
    }

    // Donors List
    public function donors(Request $request)
    {
        $query = BloodDonor::query();

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('blood_group', 'like', "%{$request->search}%")
                  ->orWhere('contact', 'like', "%{$request->search}%");
        }

        if ($request->blood_group) {
            $query->where('blood_group', $request->blood_group);
        }

        $donors = $query->latest()->paginate(10);
        return view('blood.donors', compact('donors'));
    }

    // Store Donor
    public function storeDonor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:65',
            'gender' => 'required|string',
            'blood_group' => 'required|string',
            'contact' => 'required|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'last_donation_date' => 'nullable|date',
        ]);

        BloodDonor::create($validated);

        return back()->with('success', 'Donor registered successfully.');
    }

    // Update Donor
    public function updateDonor(Request $request, $id)
    {
         $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:65',
            'gender' => 'required|string',
            'blood_group' => 'required|string',
            'contact' => 'required|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'last_donation_date' => 'nullable|date',
        ]);

        $donor = BloodDonor::findOrFail($id);
        $donor->update($validated);

        return back()->with('success', 'Donor updated successfully.');
    }

    public function destroyDonor($id)
    {
        BloodDonor::findOrFail($id)->delete();
        return back()->with('success', 'Donor deleted successfully.');
    }

    // Inventory List
    public function inventory(Request $request)
    {
        $query = BloodBag::with('donor');

        if ($request->blood_group) {
            $query->where('blood_group', $request->blood_group);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bags = $query->orderBy('expiry_date', 'asc')->paginate(15);
        $donors = BloodDonor::all(); // For dropdown

        return view('blood.inventory', compact('bags', 'donors'));
    }

    // Store Bag
    public function storeBag(Request $request)
    {
        $validated = $request->validate([
            'donor_id' => 'nullable|exists:blood_donors,id',
            'blood_group' => 'required|string',
            'bag_number' => 'required|string|unique:blood_bags,bag_number',
            'collection_date' => 'required|date',
            'expiry_date' => 'required|date|after:collection_date',
            'volume' => 'required|integer|min:100',
            'storage_location' => 'nullable|string',
        ]);

        BloodBag::create($validated);

        // Update donor last donation date if linked
        if ($request->donor_id) {
            $donor = BloodDonor::find($request->donor_id);
            $donor->update(['last_donation_date' => $request->collection_date]);
        }

        return back()->with('success', 'Blood bag added to inventory.');
    }

    // Update Bag Status
    public function updateBagStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $bag = BloodBag::findOrFail($id);
        $bag->update(['status' => $request->status]);

        return back()->with('success', 'Status updated successfully.');
    }
}
