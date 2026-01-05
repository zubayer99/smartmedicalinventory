@extends('layouts.app')

@section('title', 'Expiry Alerts - Smart Medical Inventory')
@section('page-title', 'Expiry Alerts')

@section('content')
<div class="space-y-6">
    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-5 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ $expiredCount }}</h3>
                    <p class="text-sm font-medium text-slate-500 uppercase">Expired</p>
                </div>
                <div class="p-3 bg-red-50 rounded-full text-red-600 dark:bg-slate-700 dark:text-red-400">
                    <i class="fas fa-calendar-times text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="card p-5 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ $expiringCount }}</h3>
                    <p class="text-sm font-medium text-slate-500 uppercase">Expiring (30 Days)</p>
                </div>
                <div class="p-3 bg-orange-50 rounded-full text-orange-600 dark:bg-slate-700 dark:text-orange-400">
                    <i class="fas fa-calendar-exclamation text-xl"></i>
                </div>
            </div>
        </div>

        <div class="card p-5 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-slate-800 dark:text-white">{{ $warningCount }}</h3>
                    <p class="text-sm font-medium text-slate-500 uppercase">Warning (60 Days)</p>
                </div>
                <div class="p-3 bg-yellow-50 rounded-full text-yellow-600 dark:bg-slate-700 dark:text-yellow-400">
                    <i class="fas fa-calendar-day text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts List -->
    <div class="card">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Expiry Notifications</h3>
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
                                <i class="fas fa-calendar-times"></i>
                            </div>
                        @elseif($alert->severity === 'high')
                            <div class="h-12 w-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                                <i class="fas fa-calendar-exclamation"></i>
                            </div>
                        @else
                            <div class="h-12 w-12 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center text-xl">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="text-lg font-bold text-slate-900 dark:text-white">{{ $alert->inventoryItem->item_name }}</h4>
                            @if($alert->inventoryItem->expiry_date && $alert->inventoryItem->expiry_date->isPast())
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-red-100 text-red-700 uppercase">Expired</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-orange-100 text-orange-700 uppercase">Expiring Soon</span>
                            @endif
                        </div>
                        <p class="text-slate-600 dark:text-slate-300">{{ $alert->message }}</p>
                        
                        <div class="flex flex-wrap gap-4 mt-3 text-sm text-slate-500">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-calendar text-slate-400"></i>
                                <span>Expiry: <strong>{{ $alert->inventoryItem->expiry_date ? $alert->inventoryItem->expiry_date->format('d M, Y') : 'N/A' }}</strong></span>
                            </div>
                             <div class="flex items-center gap-1">
                                <i class="fas fa-barcode text-slate-400"></i>
                                <span>Batch: {{ $alert->inventoryItem->batch_number ?? 'N/A' }}</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-box text-slate-400"></i>
                                <span>Stock: {{ $alert->inventoryItem->quantity }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="mt-4 md:mt-0 flex-shrink-0">
                         @if($alert->inventoryItem->expiry_date && $alert->inventoryItem->expiry_date->isPast())
                             <a href="{{ route('stock.consume.form') }}?item_id={{ $alert->inventoryItem->id }}" class="btn-secondary inline-flex items-center text-red-600 bg-red-50 hover:bg-red-100 border-red-200">
                                <i class="fas fa-trash-alt mr-2"></i> Dispose
                            </a>
                         @else
                             <a href="{{ route('stock.consume.form') }}?item_id={{ $alert->inventoryItem->id }}" class="btn-primary inline-flex items-center bg-orange-500 hover:bg-orange-600">
                                <i class="fas fa-box-open mr-2"></i> Use First
                            </a>
                         @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="p-12 text-center text-slate-500">
                <i class="fas fa-check-circle text-4xl mb-4 text-green-500"></i>
                <h3 class="text-lg font-medium text-slate-900 dark:text-white">No Expiry Issues</h3>
                <p>No items are expiring in the near future.</p>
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
