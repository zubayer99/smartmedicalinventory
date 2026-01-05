@extends('layouts.app')

@section('title', 'Shortage Alerts - Smart Medical Inventory')
@section('page-title', 'Shortage Alerts')

@section('content')
<div class="space-y-6">
    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-5 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ $criticalCount }}</h3>
                    <p class="text-sm font-medium text-slate-500 uppercase">Critical</p>
                </div>
                <div class="p-3 bg-red-50 rounded-full text-red-600 dark:bg-slate-700 dark:text-red-400">
                    <i class="fas fa-exclamation-circle text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="card p-5 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ $highCount }}</h3>
                    <p class="text-sm font-medium text-slate-500 uppercase">High Priority</p>
                </div>
                <div class="p-3 bg-orange-50 rounded-full text-orange-600 dark:bg-slate-700 dark:text-orange-400">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
            </div>
        </div>

        <div class="card p-5 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ $mediumCount }}</h3>
                    <p class="text-sm font-medium text-slate-500 uppercase">Medium Priority</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-full text-blue-600 dark:bg-slate-700 dark:text-blue-400">
                    <i class="fas fa-info-circle text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts List -->
    <div class="card">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Low Stock Items</h3>
            <a href="{{ route('alerts.index') }}" class="text-sm text-primary-600 hover:text-primary-800 font-medium">View All Alerts</a>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-700">
            @forelse($alerts as $alert)
            <div class="p-6 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                <div class="flex flex-col md:flex-row gap-4 items-start md:items-center">
                    <!-- Icon -->
                    <div class="flex-shrink-0">
                        @if($alert->severity === 'critical')
                            <div class="h-12 w-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-xl">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                        @elseif($alert->severity === 'high')
                            <div class="h-12 w-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        @else
                            <div class="h-12 w-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                                <i class="fas fa-info-circle"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="text-lg font-bold text-slate-900 dark:text-white">{{ $alert->inventoryItem->item_name }}</h4>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 font-mono">{{ $alert->inventoryItem->item_code }}</span>
                        </div>
                        <p class="text-slate-600 dark:text-slate-300">{{ $alert->message }}</p>
                        
                        <div class="flex flex-wrap gap-4 mt-3 text-sm text-slate-500">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-box text-slate-400"></i>
                                <span>Current: <strong>{{ $alert->inventoryItem->quantity }} {{ $alert->inventoryItem->unit_of_measure }}</strong></span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-ruler-vertical text-slate-400"></i>
                                <span>Min Level: <strong>{{ $alert->inventoryItem->minimum_stock_level }}</strong></span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-clock text-slate-400"></i>
                                <span>{{ $alert->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="mt-4 md:mt-0 flex-shrink-0">
                        <a href="{{ route('stock.add.form') }}?item_id={{ $alert->inventoryItem->id }}" class="btn-primary inline-flex items-center">
                            <i class="fas fa-plus mr-2"></i> Restock
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-12 text-center text-slate-500">
                <i class="fas fa-check-circle text-4xl mb-4 text-green-500"></i>
                <h3 class="text-lg font-medium text-slate-900 dark:text-white">Inventory Healthy</h3>
                <p>No shortages detected.</p>
            </div>
            @endforelse
        </div>

        @if($alerts->hasPages())
        <div class="p-6 border-t border-slate-100 dark:border-slate-700">
            {{ $alerts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
