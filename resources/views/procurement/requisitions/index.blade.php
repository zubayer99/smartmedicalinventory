@extends('layouts.app')

@section('title', 'My Requisitions - Smart Medical Inventory')
@section('page-title', 'My Purchase Requisitions')

@section('content')
<div class="space-y-6">
    <!-- Premium Header -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-600 via-pink-600 to-rose-600 p-8 shadow-2xl shadow-purple-500/30">
        <div class="absolute inset-0 bg-grid-white/10"></div>
        <div class="relative z-10 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold text-white mb-2">My Requisitions</h2>
                <p class="text-purple-100">Track your supply requests and their approval status</p>
            </div>
            <a href="{{ route('procurement.requisitions.create') }}" class="inline-flex items-center px-6 py-3 bg-white text-purple-700 rounded-xl hover:bg-purple-50 transition-all duration-200 font-semibold shadow-lg group">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> 
                New Requisition
            </a>
        </div>
        <div class="absolute -bottom-6 -right-6 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-4 gap-4">
        @php
            $pending = $requisitions->where('status', 'pending')->count();
            $approved = $requisitions->where('status', 'approved')->count();
            $rejected = $requisitions->where('status', 'rejected')->count();
            $ordered = $requisitions->where('status', 'ordered')->count();
        @endphp
        
        <div class="card border-2 border-slate-100 dark:border-slate-700 p-4">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                    <i class="fas fa-clock text-slate-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase font-bold">Pending</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $pending }}</p>
                </div>
            </div>
        </div>

        <div class="card border-2 border-emerald-100 dark:border-emerald-900/50 bg-emerald-50/30 dark:bg-emerald-900/10 p-4">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center">
                    <i class="fas fa-check text-emerald-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-emerald-700 dark:text-emerald-400 uppercase font-bold">Approved</p>
                    <p class="text-2xl font-bold text-emerald-800 dark:text-emerald-300">{{ $approved }}</p>
                </div>
            </div>
        </div>

        <div class="card border-2 border-rose-100 dark:border-rose-900/50 bg-rose-50/30 dark:bg-rose-900/10 p-4">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-xl bg-rose-100 dark:bg-rose-900/50 flex items-center justify-center">
                    <i class="fas fa-times text-rose-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-rose-700 dark:text-rose-400 uppercase font-bold">Rejected</p>
                    <p class="text-2xl font-bold text-rose-800 dark:text-rose-300">{{ $rejected }}</p>
                </div>
            </div>
        </div>

        <div class="card border-2 border-indigo-100 dark:border-indigo-900/50 bg-indigo-50/30 dark:bg-indigo-900/10 p-4">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-indigo-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-indigo-700 dark:text-indigo-400 uppercase font-bold">Ordered</p>
                    <p class="text-2xl font-bold text-indigo-800 dark:text-indigo-300">{{ $ordered }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Requisitions Grid -->
    <div class="grid gap-4">
        @forelse($requisitions as $req)
        <div class="card border-2 border-slate-100 dark:border-slate-700 hover:shadow-xl transition-all duration-300 overflow-hidden group">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-4">
                        @php
                            $priorityConfig = [
                                'low' => ['icon' => 'fa-minus', 'bg' => 'bg-slate-100 dark:bg-slate-700', 'text' => 'text-slate-600'],
                                'medium' => ['icon' => 'fa-equals', 'bg' => 'bg-blue-100 dark:bg-blue-900/50', 'text' => 'text-blue-600'],
                                'high' => ['icon' => 'fa-exclamation', 'bg' => 'bg-amber-100 dark:bg-amber-900/50', 'text' => 'text-amber-600'],
                                'emergency' => ['icon' => 'fa-exclamation-triangle', 'bg' => 'bg-red-100 dark:bg-red-900/50', 'text' => 'text-red-600'],
                            ];
                            $config = $priorityConfig[$req->priority] ?? $priorityConfig['medium'];
                        @endphp
                        <div class="h-14 w-14 rounded-xl {{ $config['bg'] }} flex items-center justify-center">
                            <i class="fas {{ $config['icon'] }} text-2xl {{ $config['text'] }}"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ $req->item_name }}</h3>
                            <p class="text-sm text-slate-500">Requested {{ $req->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div>
                        @php
                            $statusClasses = [
                                'pending' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'approved' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-rose-100 text-rose-700 border-rose-200',
                                'ordered' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                            ];
                        @endphp
                        <span class="px-4 py-2 text-sm font-bold rounded-xl border-2 {{ $statusClasses[$req->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ ucfirst($req->status) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-1">Quantity</p>
                        <p class="text-lg font-bold text-slate-800 dark:text-white">{{ $req->quantity }} units</p>
                    </div>
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-1">Priority</p>
                        <p class="text-lg font-bold text-slate-800 dark:text-white capitalize">{{ $req->priority }}</p>
                    </div>
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-1">Date</p>
                        <p class="text-lg font-bold text-slate-800 dark:text-white">{{ $req->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                @if($req->notes)
                <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border-l-4 border-blue-500 mb-4">
                    <p class="text-xs font-bold text-blue-700 dark:text-blue-400 uppercase mb-1">Your Notes</p>
                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ $req->notes }}</p>
                </div>
                @endif

                @if($req->admin_notes)
                <div class="p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg border-l-4 border-purple-500">
                    <p class="text-xs font-bold text-purple-700 dark:text-purple-400 uppercase mb-1">Admin Response</p>
                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ $req->admin_notes }}</p>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="card p-12 text-center">
            <div class="h-20 w-20 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-file-invoice text-3xl text-slate-400"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">No Requisitions Yet</h3>
            <p class="text-slate-500 mb-4">Submit your first supply request to get started.</p>
            <a href="{{ route('procurement.requisitions.create') }}" class="btn-primary inline-flex items-center">
                <i class="fas fa-plus mr-2"></i> Create Requisition
            </a>
        </div>
        @endforelse
    </div>

    @if($requisitions->hasPages())
    <div class="flex justify-center">
        {{ $requisitions->links() }}
    </div>
    @endif
</div>
@endsection
