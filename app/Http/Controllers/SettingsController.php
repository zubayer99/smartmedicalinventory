<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        return view('settings.index', compact('maintenanceMode'));
    }

    public function toggleMaintenance(Request $request)
    {
        $status = $request->input('status', '0');
        Setting::set('maintenance_mode', $status);

        return back()->with('success', 'Maintenance mode ' . ($status == '1' ? 'enabled' : 'disabled') . '.');
    }
}
