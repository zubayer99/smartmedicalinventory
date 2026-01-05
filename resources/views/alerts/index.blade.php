@extends('layouts.app')

@section('title', 'Alerts - Smart Medical Inventory')
@section('page-title', 'System Alerts')

@section('content')
<div class="space-y-6">
    <!-- Header Controls -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-start md:items-center">
        <div class="flex gap-2">
            <a href="{{ route('alerts.shortage') }}" class="inline-flex items-center px-4 py-2 bg-amber-100 text-amber-800 rounded-lg hover:bg-amber-200 transition-colors">
                <i class="fas fa-exclamation-triangle mr-2"></i> Shortage Alerts
            </a>
            <a href="{{ route('alerts.expiry') }}" class="inline-flex items-center px-4 py-2 bg-red-100 text-red-800 rounded-lg hover:bg-red-200 transition-colors">
                <i class="fas fa-calendar-times mr-2"></i> Expiry Alerts
            </a>
        </div>
    </div>

    <!-- Settings Card -->
    @if(auth()->user()->hasRole(['admin', 'superadmin']))
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700" x-data="{ expanded: false }">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center cursor-pointer" @click="expanded = !expanded">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-cog text-slate-600"></i> Alert Settings
            </h3>
            <i class="fas fa-chevron-down text-slate-400 transition-transform" :class="expanded ? 'rotate-180' : ''"></i>
        </div>
        
        <div x-show="expanded" x-collapse style="display: none;">
            <div class="p-6">
                <form action="{{ route('alerts.settings.update') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="low_stock_threshold_days" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Low Stock Threshold (Days)</label>
                            <input type="number" 
                                   name="low_stock_threshold_days" 
                                   id="low_stock_threshold_days" 
                                   class="form-control" 
                                   value="{{ $settings->low_stock_threshold_days }}" 
                                   min="1" 
                                   max="100">
                        </div>

                        <div>
                            <label for="expiry_warning_days" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Expiry Warning (Days Before)</label>
                            <input type="number" 
                                   name="expiry_warning_days" 
                                   id="expiry_warning_days" 
                                   class="form-control" 
                                   value="{{ $settings->expiry_warning_days }}" 
                                   min="1" 
                                   max="365">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <label class="flex items-center gap-3 p-3 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <input type="checkbox" 
                                   name="email_notifications" 
                                   class="rounded text-primary-600 focus:ring-primary-500 w-5 h-5"
                                   value="1" 
                                    {{ $settings->email_notifications ? 'checked' : '' }}>
                            <span class="text-slate-700 dark:text-slate-200">Enable Email Notifications</span>
                        </label>

                        <label class="flex items-center gap-3 p-3 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <input type="checkbox" 
                                   name="system_notifications" 
                                   class="rounded text-primary-600 focus:ring-primary-500 w-5 h-5"
                                   value="1" 
                                    {{ $settings->system_notifications ? 'checked' : '' }}>
                            <span class="text-slate-700 dark:text-slate-200">Enable System Notifications</span>
                        </label>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save mr-2"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Alerts List -->
    <div class="card">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700">
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Recent Alerts</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Severity</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Item</th>
                        <th class="px-6 py-3">Message</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($alerts as $alert)
                    <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50 transition-colors {{ $alert->is_read ? 'opacity-60 grayscale-[0.5]' : '' }}">
                        <td class="px-6 py-4">
                            @if($alert->severity === 'critical')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full dark:bg-red-900/30 dark:text-red-300">Critical</span>
                            @elseif($alert->severity === 'high')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-orange-800 bg-orange-100 rounded-full dark:bg-orange-900/30 dark:text-orange-300">High</span>
                            @elseif($alert->severity === 'medium')
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900/30 dark:text-blue-300">Medium</span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-slate-800 bg-slate-100 rounded-full dark:bg-slate-700 dark:text-slate-300">Low</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($alert->alert_type === 'shortage')
                                <span class="inline-flex items-center gap-1 text-amber-600 dark:text-amber-400 font-medium">
                                    <i class="fas fa-arrow-down"></i> Shortage
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-red-600 dark:text-red-400 font-medium">
                                    <i class="fas fa-clock"></i> Expiry
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-900 dark:text-white">{{ $alert->inventoryItem->item_name ?? 'N/A' }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $alert->inventoryItem->item_code ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 max-w-xs truncate" title="{{ $alert->message }}">
                            {{ $alert->message }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $alert->created_at->format('d M, H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($alert->is_read)
                                <span class="text-xs font-medium text-slate-500">Read</span>
                            @else
                                <span class="text-xs font-bold text-primary-600">New</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-500">
                                <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
                                <p class="text-base font-medium text-slate-900 dark:text-white">All good!</p>
                                <p class="text-sm">No alerts found at this time.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($alerts->hasPages())
        <div class="p-6 border-t border-slate-100 dark:border-slate-700">
            {{ $alerts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
