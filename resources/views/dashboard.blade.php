@extends('layouts.app')

@section('title', 'Dashboard - Smart Medical Inventory')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Items -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wide">Total Items</p>
                    <h3 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">{{ number_format($totalItems) }}</h3>
                </div>
                <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">
                    <i class="fas fa-boxes text-2xl text-indigo-600 dark:text-indigo-400"></i>
                </div>
            </div>
        </div>

        <!-- Total Value -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wide">Total Value</p>
                    <h3 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">৳{{ number_format($totalValue) }}</h3>
                </div>
                <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg">
                    <i class="fas fa-coins text-2xl text-emerald-600 dark:text-emerald-400"></i>
                </div>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wide">Low Stock</p>
                    <h3 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">{{ number_format($lowStockItems) }}</h3>
                    @if($lowStockItems > 0)
                        <a href="{{ route('alerts.shortage') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium mt-2 inline-block">
                            View Details →
                        </a>
                    @endif
                </div>
                <div class="p-4 bg-amber-50 dark:bg-amber-900/20 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-2xl text-amber-600 dark:text-amber-400"></i>
                </div>
            </div>
        </div>

        <!-- Expiring Soon -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wide">Expiring Soon</p>
                    <h3 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">{{ number_format($expiringItems) }}</h3>
                    @if($expiringItems > 0)
                        <a href="{{ route('alerts.expiry') }}" class="text-sm text-rose-600 hover:text-rose-700 font-medium mt-2 inline-block">
                            View Details →
                        </a>
                    @endif
                </div>
                <div class="p-4 bg-rose-50 dark:bg-rose-900/20 rounded-lg">
                    <i class="fas fa-clock text-2xl text-rose-600 dark:text-rose-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Notices & Reminders -->
    @if($notices->count() > 0)
    <div class="grid grid-cols-1 gap-6">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 bg-blue-50 dark:bg-blue-900/10 border-b border-blue-100 dark:border-blue-900/20">
                <h3 class="font-bold text-blue-900 dark:text-blue-300 flex items-center gap-2">
                    <i class="fas fa-bullhorn"></i> Important Notices & Reminders
                </h3>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-700">
                @foreach($notices as $notice)
                <div class="p-4 flex items-start gap-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                    <div class="flex-shrink-0 mt-1">
                        @if($notice->type == 'task')
                            <div class="h-10 w-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600 flex items-center justify-center">
                                <i class="fas fa-tasks"></i>
                            </div>
                        @else
                            <div class="h-10 w-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center">
                                <i class="fas fa-info-circle"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h4 class="font-bold text-slate-800 dark:text-white">{{ $notice->title }}</h4>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $notice->priority === 'high' ? 'bg-red-100 text-red-700' : ($notice->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                {{ $notice->priority }}
                            </span>
                            @if($notice->due_date)
                                <span class="text-[10px] font-medium text-slate-500 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-full">
                                    <i class="fas fa-calendar-day mr-1"></i> Due: {{ $notice->due_date->format('d M, Y') }}
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $notice->content }}</p>
                        <div class="mt-2 text-[10px] text-slate-400">
                            Posted {{ $notice->created_at->diffForHumans() }} by {{ $notice->creator->name }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Consumption Trend -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <i class="fas fa-chart-line text-indigo-600"></i> Consumption Trend (Last 6 Months)
            </h3>
            <canvas id="consumptionChart" height="250"></canvas>
        </div>

        <!-- Stock by Category -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <i class="fas fa-chart-pie text-emerald-600"></i> Stock Value by Category
            </h3>
            <canvas id="categoryChart" height="250"></canvas>
        </div>
    </div>

    <!-- Critical & Alerts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Critical Items (ICU/ER) -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 lg:col-span-2">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-heartbeat text-rose-600"></i> Critical Stock (ICU/ER)
                </h3>
                <span class="text-xs font-semibold px-3 py-1 bg-rose-100 text-rose-700 dark:bg-rose-900/20 dark:text-rose-400 rounded-full">Top 10 Critical</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                        <tr>
                            <th class="px-6 py-3">Item Name</th>
                            <th class="px-6 py-3">Category</th>
                            <th class="px-6 py-3">Quantity</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse($criticalItems as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50">
                            <td class="px-6 py-3 font-medium text-slate-900 dark:text-white">{{ $item->item_name }}</td>
                            <td class="px-6 py-3 text-slate-500">{{ $item->category }}</td>
                            <td class="px-6 py-3 font-bold text-slate-800 dark:text-slate-200">{{ $item->quantity }} {{ $item->unit_of_measure }}</td>
                            <td class="px-6 py-3">
                                @if($item->quantity == 0)
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Out of Stock</span>
                                @elseif($item->quantity <= $item->minimum_stock_level)
                                    <span class="px-2 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">Low</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">OK</span>
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                <a href="{{ route('stock.add.form', ['item_id' => $item->id]) }}" class="text-primary-600 hover:text-primary-800 font-medium text-xs"> Restock</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-slate-500">No critical items found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Alerts -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-bell text-amber-600"></i> Recent Alerts
                </h3>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-700 max-h-[400px] overflow-y-auto">
                @forelse($recentAlerts as $alert)
                <div class="p-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-1">
                            @if($alert->severity == 'critical')
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            @elseif($alert->severity == 'high')
                                <i class="fas fa-exclamation-triangle text-orange-500"></i>
                            @else
                                <i class="fas fa-info-circle text-blue-500"></i>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $alert->message }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $alert->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center text-slate-500">
                    <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                    <p>All good! No active alerts.</p>
                </div>
                @endforelse
            </div>
            <div class="p-3 border-t border-slate-100 dark:border-slate-700 text-center">
                <a href="{{ route('alerts.index') }}" class="text-sm text-primary-600 hover:text-primary-800 font-medium">View All Alerts</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Stocks by Category Chart
    const ctxCategory = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCategory, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($stockByCategory->pluck('category')) !!},
            datasets: [{
                data: {!! json_encode($stockByCategory->pluck('total')) !!},
                backgroundColor: [
                    '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'
                ],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                    }
                }
            },
            cutout: '70%',
        }
    });

    // Consumption Trend Chart
    const ctxTrend = document.getElementById('consumptionChart').getContext('2d');
    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: {!! json_encode($consumptionTrend->pluck('month')) !!},
            datasets: [{
                label: 'Items Consumed',
                data: {!! json_encode($consumptionTrend->pluck('total')) !!},
                borderColor: '#0ea5e9',
                backgroundColor: 'rgba(14, 165, 233, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
