@extends('layouts.app')

@section('title', 'Blood Bank Dashboard - Smart Medical Inventory')
@section('page-title', 'Blood Bank Management')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Bags -->
    <div class="card p-6 border-l-4 border-red-500">
        <div class="flex items-center">
            <div class="p-3 bg-red-100 rounded-full text-red-600 mr-4">
                <i class="fas fa-prescription-bottle text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Total Blood Bags</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $totalBags }}</h3>
            </div>
        </div>
    </div>

    <!-- Total Donors -->
    <div class="card p-6 border-l-4 border-blue-500">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full text-blue-600 mr-4">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">registered Donors</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $totalDonors }}</h3>
            </div>
        </div>
    </div>

    <!-- Expiring Soon -->
    <div class="card p-6 border-l-4 border-yellow-500">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full text-yellow-600 mr-4">
                <i class="fas fa-clock text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500 font-medium">Expiring Soon (7 Days)</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $expiringBags }}</h3>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card p-6 flex flex-col justify-center gap-3">
        <a href="{{ route('blood.donors') }}" class="btn-primary w-full text-center">
            <i class="fas fa-user-plus mr-2"></i> Manage Donors
        </a>
        <a href="{{ route('blood.inventory') }}" class="btn-secondary w-full text-center">
            <i class="fas fa-plus-circle mr-2"></i> Manage Inventory
        </a>
    </div>
</div>

<!-- Stock Levels Grid -->
<div class="mb-8">
    <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Current Stock Levels</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($stockLevels as $group => $count)
            <div class="card p-4 text-center hover:shadow-md transition-shadow {{ $count < 5 ? 'border-2 border-red-200 bg-red-50 dark:bg-red-900/10' : '' }}">
                <div class="text-3xl font-black {{ $count < 5 ? 'text-red-600' : 'text-slate-700 dark:text-slate-200' }} mb-2">{{ $group }}</div>
                <div class="text-sm text-slate-500 uppercase font-semibold">
                    {{ $count }} Units
                </div>
                <!-- Drop (Visual) -->
                <div class="mt-2 text-red-500 opacity-20">
                    <i class="fas fa-tint text-4xl"></i>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
