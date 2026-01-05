@extends('layouts.app')

@section('title', 'Export Data - Smart Medical Inventory')
@section('page-title', 'Export Data Center')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="card p-6 border-l-4 border-primary-500">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Export Center</h3>
        <p class="text-slate-500 dark:text-slate-400 mt-1">
            Download your inventory data in PDF or CSV formats for offline reporting and analysis.
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Full Inventory -->
        <div class="card hover:shadow-md transition-shadow">
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                <h4 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-boxes text-primary-500"></i> Full Inventory
                </h4>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-500 mb-4">Complete list of all inventory items including stock levels and prices.</p>
                <div class="flex gap-3">
                    <form action="{{ route('export.pdf') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="inventory">
                        <button type="submit" class="w-full btn-secondary text-red-600 hover:bg-red-50 border-red-200">
                            <i class="fas fa-file-pdf mr-2"></i> PDF
                        </button>
                    </form>
                    <form action="{{ route('export.csv') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="inventory">
                        <button type="submit" class="w-full btn-secondary text-green-600 hover:bg-green-50 border-green-200">
                            <i class="fas fa-file-csv mr-2"></i> CSV
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="card hover:shadow-md transition-shadow">
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-amber-50 dark:bg-amber-900/10">
                <h4 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-amber-500"></i> Low Stock Items
                </h4>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-500 mb-4">Items currently below their minimum stock level threshold.</p>
                <div class="flex gap-3">
                    <form action="{{ route('export.pdf') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="low_stock">
                        <button type="submit" class="w-full btn-secondary text-red-600 hover:bg-red-50 border-red-200">
                            <i class="fas fa-file-pdf mr-2"></i> PDF
                        </button>
                    </form>
                    <form action="{{ route('export.csv') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="low_stock">
                        <button type="submit" class="w-full btn-secondary text-green-600 hover:bg-green-50 border-green-200">
                            <i class="fas fa-file-csv mr-2"></i> CSV
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Expiring Items -->
        <div class="card hover:shadow-md transition-shadow">
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-orange-50 dark:bg-orange-900/10">
                <h4 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-calendar-times text-orange-500"></i> Expiring Items
                </h4>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-500 mb-4">Items expiring within the next 30 days or already expired.</p>
                <div class="flex gap-3">
                    <form action="{{ route('export.pdf') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="expiring">
                        <button type="submit" class="w-full btn-secondary text-red-600 hover:bg-red-50 border-red-200">
                            <i class="fas fa-file-pdf mr-2"></i> PDF
                        </button>
                    </form>
                    <form action="{{ route('export.csv') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="expiring">
                        <button type="submit" class="w-full btn-secondary text-green-600 hover:bg-green-50 border-green-200">
                            <i class="fas fa-file-csv mr-2"></i> CSV
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Transactions -->
        <div class="card hover:shadow-md transition-shadow">
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-cyan-50 dark:bg-cyan-900/10">
                <h4 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-history text-cyan-600"></i> Stock Transactions
                </h4>
            </div>
            <div class="p-6">
                <p class="text-sm text-slate-500 mb-4">Complete history of all stock additions, consumption, and transfers.</p>
                <div class="flex gap-3">
                    <form action="{{ route('export.pdf') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="transactions">
                        <button type="submit" class="w-full btn-secondary text-red-600 hover:bg-red-50 border-red-200">
                            <i class="fas fa-file-pdf mr-2"></i> PDF
                        </button>
                    </form>
                    <form action="{{ route('export.csv') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="transactions">
                        <button type="submit" class="w-full btn-secondary text-green-600 hover:bg-green-50 border-green-200">
                            <i class="fas fa-file-csv mr-2"></i> CSV
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="card p-4 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
        <div class="flex gap-4">
            <div class="flex-shrink-0 text-primary-500">
                <i class="fas fa-info-circle text-xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-sm text-slate-800 dark:text-white uppercase tracking-wide">Export Guide</h4>
                <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-slate-600 dark:text-slate-400">
                    <div>
                        <strong class="text-slate-800 dark:text-slate-200"><i class="fas fa-file-pdf"></i> PDF:</strong>
                        Best for printing and official signed reports.
                    </div>
                    <div>
                        <strong class="text-slate-800 dark:text-slate-200"><i class="fas fa-file-csv"></i> CSV:</strong>
                        Universal format for importing into other systems.
                    </div>
                    <div>
                        <strong class="text-slate-800 dark:text-slate-200"><i class="fas fa-clock"></i> Real-time:</strong>
                        Data is generated live from the database.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
