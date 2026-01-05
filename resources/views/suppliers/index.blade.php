@extends('layouts.app')

@section('title', 'Suppliers - Smart Medical Inventory')
@section('page-title', 'Supplier Directory')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($suppliers as $supplier)
        <div class="card p-6 flex flex-col items-center text-center">
            <div class="h-20 w-20 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-3xl font-bold mb-4">
                {{ substr($supplier->name, 0, 1) }}
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ $supplier->name }}</h3>
            <p class="text-sm text-slate-500 mb-2">{{ $supplier->hospital_name ?: 'Global Supplier' }}</p>
            
            <div class="flex items-center gap-1 text-yellow-500 mb-4">
                @php $avg = $supplier->averageRating(); @endphp
                @for($i = 1; $i <= 5; $i++)
                    <i class="fa{{ $i <= round($avg) ? 's' : 'r' }} fa-star"></i>
                @endfor
                <span class="text-xs text-slate-400 ml-1">({{ $supplier->ratings_count }} reviews)</span>
            </div>

            <div class="w-full pt-4 border-t dark:border-slate-700 flex justify-center gap-3">
                <a href="{{ route('suppliers.ratings', $supplier->id) }}" class="btn-primary w-full">
                    <i class="fas fa-star mr-2"></i> Rate & Review
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full card p-12 text-center text-slate-500">
            <i class="fas fa-truck-loading text-5xl mb-4 opacity-20"></i>
            <p>No suppliers registered in the system.</p>
        </div>
    @endforelse
</div>
@endsection
