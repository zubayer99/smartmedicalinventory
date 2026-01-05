@extends('layouts.app')

@section('title', 'System Settings - Smart Medical Inventory')
@section('page-title', 'Global Settings')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-6 border-b pb-4">General Settings</h3>
        
        <div class="space-y-6">
            <!-- Maintenance Mode -->
            <div class="flex items-start justify-between p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                <div class="flex-1 pr-4">
                    <h4 class="font-bold text-slate-900 dark:text-white mb-1">Maintenance Mode</h4>
                    <p class="text-xs text-slate-500">
                        When enabled, only SuperAdmins can access the system. Other users will see a maintenance page (except for the Crisis Panel).
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <form action="{{ route('settings.maintenance.toggle') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="{{ $maintenanceMode == '1' ? '0' : '1' }}">
                        <button type="submit" 
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none {{ $maintenanceMode == '1' ? 'bg-red-500' : 'bg-slate-200 dark:bg-slate-600' }}">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform {{ $maintenanceMode == '1' ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="p-4 border border-dashed rounded-xl border-slate-200 dark:border-slate-700">
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">System Information</h4>
                <div class="grid grid-cols-2 gap-y-3 text-xs">
                    <div class="text-slate-500">Environment</div>
                    <div class="font-mono font-bold">{{ app()->environment() }}</div>
                    <div class="text-slate-500">Laravel Version</div>
                    <div class="font-mono font-bold">{{ app()->version() }}</div>
                    <div class="text-slate-500">PHP Version</div>
                    <div class="font-mono font-bold">{{ PHP_VERSION }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
