@extends('layouts.app')

@section('title', 'Emergency Panel - Smart Medical Inventory')
@section('page-title', 'Emergency & Crisis Panel')

@section('content')
<!-- Active Crisis Alert -->
@if($activeEvents->count() > 0)
    <div class="mb-8 p-6 bg-red-600 rounded-lg shadow-lg text-white animate-pulse">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <i class="fas fa-exclamation-triangle text-4xl"></i>
                <div>
                    <h2 class="text-2xl font-bold uppercase">Active Emergency In Progress</h2>
                    <p class="opacity-90">{{ $activeEvents->count() }} critical events require immediate attention.</p>
                </div>
            </div>
            <a href="#active-list" class="bg-white text-red-600 px-4 py-2 rounded font-bold hover:bg-red-50 transition-colors">View Details</a>
        </div>
    </div>
@else
    <div class="mb-8 p-6 bg-green-500 rounded-lg shadow-lg text-white">
        <div class="flex items-center gap-4">
            <i class="fas fa-check-circle text-4xl"></i>
            <div>
                <h2 class="text-2xl font-bold">System Normal</h2>
                <p class="opacity-90">No active emergency events reported.</p>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Active Events List -->
    <div class="md:col-span-2" id="active-list">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Active Events</h3>
            <a href="{{ route('crisis.create') }}" class="btn-primary bg-red-600 hover:bg-red-700 border-red-600">
                <i class="fas fa-bullhorn mr-2"></i> Report Emergency
            </a>
        </div>

        @forelse($activeEvents as $event)
            <div class="card p-6 mb-4 border-l-8 {{ $event->severity === 'critical' ? 'border-red-600 bg-red-50 dark:bg-red-900/10' : ($event->severity === 'high' ? 'border-orange-500' : 'border-yellow-500') }}">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-1 rounded text-xs font-bold uppercase text-white {{ $event->severity === 'critical' ? 'bg-red-600' : ($event->severity === 'high' ? 'bg-orange-500' : 'bg-yellow-500') }}">
                                {{ $event->severity }}
                            </span>
                            <span class="text-sm text-slate-500"><i class="fas fa-map-marker-alt mr-1"></i> {{ $event->location }}</span>
                            <span class="text-sm text-slate-500"><i class="fas fa-clock mr-1"></i> {{ $event->created_at->diffForHumans() }}</span>
                        </div>
                        <h4 class="text-xl font-bold text-slate-800 dark:text-white mb-2">{{ $event->title }}</h4>
                        <p class="text-slate-600 dark:text-slate-300 mb-4">{{ $event->description }}</p>
                        <div class="flex items-center gap-2">
                            <div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold">
                                {{ substr($event->reporter->name, 0, 1) }}
                            </div>
                            <span class="text-xs font-medium text-slate-500">Reported by {{ $event->reporter->name }}</span>
                        </div>
                    </div>
                    
                    @if(auth()->user()->hasRole(['admin', 'superadmin']))
                    <form action="{{ route('crisis.resolve', $event->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary text-green-600 hover:text-green-700 hover:bg-green-50" title="Mark as Resolved">
                            <i class="fas fa-check mr-2"></i> Resolve
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="card p-8 text-center text-slate-500">
                <i class="fas fa-shield-alt text-4xl mb-3 text-slate-300"></i>
                <p>No active threats or emergencies.</p>
            </div>
        @endforelse
    </div>

    <!-- History -->
    <div>
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Recent History</h3>
        <div class="card p-4">
            <ul class="space-y-4">
                @forelse($history as $event)
                    <li class="border-b border-slate-100 dark:border-slate-700 pb-4 last:border-0 last:pb-0">
                        <div class="flex items-start gap-3">
                            <div class="mt-1">
                                <i class="fas fa-history text-slate-400"></i>
                            </div>
                            <div>
                                <h5 class="font-semibold text-sm text-slate-700 dark:text-slate-200">{{ $event->title }}</h5>
                                <p class="text-xs text-slate-500 mb-1">
                                    Resolved {{ $event->resolved_at ? $event->resolved_at->diffForHumans() : '' }}
                                </p>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-600">
                                    {{ $event->severity }}
                                </span>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-slate-400 text-center py-4">No history available.</li>
                @endforelse
            </ul>
            <div class="mt-4">
                {{ $history->links() }}
            </div>
        </div>

        <!-- Emergency Contacts Widget -->
        <div class="card p-4 mt-6 bg-slate-800 text-white">
            <h3 class="font-bold mb-3"><i class="fas fa-phone-alt mr-2"></i> Quick Contacts</h3>
            <ul class="text-sm space-y-2">
                <li class="flex justify-between"><span>Security</span> <span class="font-mono">101</span></li>
                <li class="flex justify-between"><span>Maintenance</span> <span class="font-mono">102</span></li>
                <li class="flex justify-between"><span>IT Support</span> <span class="font-mono">103</span></li>
                <li class="flex justify-between"><span>Director</span> <span class="font-mono">104</span></li>
            </ul>
        </div>
    </div>
</div>
@endsection
