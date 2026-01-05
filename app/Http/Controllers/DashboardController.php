<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Alert;
use App\Models\StockTransaction;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Cache statistics for 5 minutes
        $stats = \Illuminate\Support\Facades\Cache::remember('dashboard.stats', 300, function () {
            return [
                'totalItems' => InventoryItem::count(),
                'lowStockItems' => InventoryItem::lowStock()->count(),
                'expiringItems' => InventoryItem::expiring(30)->count(),
                'expiredItems' => InventoryItem::expired()->count(),
                'totalValue' => InventoryItem::sum(DB::raw('quantity * unit_price')),
                
                // Get critical stock items (ICU/ER)
                'criticalItems' => InventoryItem::critical()
                    ->orderBy('quantity', 'asc')
                    ->limit(10)
                    ->get(),
                
                // Stock by category for chart
                'stockByCategory' => InventoryItem::select('category', DB::raw('SUM(quantity) as total'))
                    ->groupBy('category')
                    ->get(),
                
                // Monthly consumption trend (last 6 months)
                'consumptionTrend' => StockTransaction::where('transaction_type', 'consume')
                    ->where('created_at', '>=', now()->subMonths(6))
                    ->select(
                        DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                        DB::raw('SUM(quantity) as total')
                    )
                    ->groupBy('month')
                    ->orderBy('month')
                    ->get(),
                
                // Low stock alerts by severity
                'alertsBySeverity' => Alert::select('severity', DB::raw('COUNT(*) as count'))
                    ->unread()
                    ->groupBy('severity')
                    ->get(),
            ];
        });
        
        // Get recent alerts (Real-time, not cached)
        $recentAlerts = Alert::with('inventoryItem')
            ->unread()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Get recent transactions (Real-time, not cached)
        $recentTransactions = StockTransaction::with(['inventoryItem', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get active notices/tasks for user role
        $notices = Notice::active()
            ->forRole(Auth::user()->role)
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', array_merge($stats, [
            'recentAlerts' => $recentAlerts,
            'recentTransactions' => $recentTransactions,
            'notices' => $notices
        ]));
    }
}
