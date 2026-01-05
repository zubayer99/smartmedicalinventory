@extends('layouts.app')

@section('title', 'Purchase Orders - Smart Medical Inventory')
@section('page-title', 'Purchase Order Management')

@section('content')
<div class="space-y-6">
    <!-- Premium Header -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-600 via-blue-600 to-indigo-600 p-8 shadow-2xl shadow-cyan-500/30">
        <div class="absolute inset-0 bg-grid-white/10"></div>
        <div class="relative z-10 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold text-white mb-2">Purchase Orders</h2>
                <p class="text-cyan-100">Manage formal procurement orders to suppliers</p>
            </div>
            <a href="{{ route('procurement.orders.create') }}" class="inline-flex items-center px-6 py-3 bg-white text-cyan-700 rounded-xl hover:bg-cyan-50 transition-all duration-200 font-semibold shadow-lg group">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> 
                New Purchase Order
            </a>
        </div>
        <div class="absolute -bottom-6 -right-6 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Orders Grid -->
    <div class="grid gap-6">
        @forelse($orders as $order)
        <div class="card border-2 border-slate-100 dark:border-slate-700 hover:shadow-xl transition-all duration-300 overflow-hidden group">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ $order->order_number }}</h3>
                            <p class="text-sm text-slate-500">Created {{ $order->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div>
                        @php
                            $statusClasses = [
                                'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'sent' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'processing' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'shipped' => 'bg-purple-100 text-purple-700 border-purple-200',
                                'delivered' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'cancelled' => 'bg-rose-100 text-rose-700 border-rose-200',
                            ];
                        @endphp
                        <span class="px-4 py-2 text-sm font-bold rounded-xl border-2 {{ $statusClasses[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-4 mb-4">
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-1">Supplier</p>
                        <p class="font-bold text-slate-800 dark:text-white">{{ $order->supplier->name }}</p>
                    </div>
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-1">Total Amount</p>
                        <p class="font-bold text-slate-800 dark:text-white">৳{{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-1">Items</p>
                        <p class="font-bold text-slate-800 dark:text-white">{{ $order->items->count() }} items</p>
                    </div>
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-1">Expected Delivery</p>
                        <p class="font-bold text-slate-800 dark:text-white">{{ $order->expected_delivery_date ? $order->expected_delivery_date->format('M d, Y') : 'TBD' }}</p>
                    </div>
                </div>

                @if($order->items->count() > 0)
                <div class="border-t border-slate-100 dark:border-slate-700 pt-4">
                    <p class="text-xs font-bold text-slate-500 uppercase mb-2">Order Items</p>
                    <div class="space-y-2">
                        @foreach($order->items->take(3) as $item)
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-700 dark:text-slate-300">{{ $item->item_name }}</span>
                            <span class="font-semibold text-slate-600 dark:text-slate-400">{{ $item->quantity }} × ৳{{ number_format($item->unit_price, 2) }}</span>
                        </div>
                        @endforeach
                        @if($order->items->count() > 3)
                        <p class="text-xs text-slate-500 italic">+ {{ $order->items->count() - 3 }} more items</p>
                        @endif
                    </div>
                </div>
                @endif

                @if($order->status !== 'delivered' && $order->status !== 'cancelled')
                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700" x-data="{ open: false }">
                    <button @click="open = true" class="text-sm font-bold text-primary-600 hover:text-primary-700 uppercase tracking-wider">
                        Update Status <i class="fas fa-chevron-right ml-1"></i>
                    </button>

                    <template x-if="open">
                        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                <div class="fixed inset-0 bg-slate-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="open = false"></div>
                                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                    <form method="POST" action="{{ route('procurement.orders.status', $order->id) }}">
                                        @csrf
                                        <div class="p-6">
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Update Order Status</h3>
                                            <div class="space-y-3">
                                                @foreach(['sent', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                                <label class="flex items-center p-3 border-2 border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                                                    <input type="radio" name="status" value="{{ $status }}" class="mr-3" required>
                                                    <span class="font-semibold text-slate-800 dark:text-white">{{ ucfirst($status) }}</span>
                                                </label>
                                                @endforeach
                                            </div>
                                            <div class="flex justify-end gap-3 mt-6">
                                                <button type="button" @click="open = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg font-semibold">Cancel</button>
                                                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg font-semibold hover:bg-primary-700">Update Status</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="card p-12 text-center">
            <div class="h-20 w-20 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shopping-cart text-3xl text-slate-400"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">No Purchase Orders Yet</h3>
            <p class="text-slate-500 mb-4">Create your first purchase order from approved requisitions.</p>
            <a href="{{ route('procurement.orders.create') }}" class="btn-primary inline-flex items-center">
                <i class="fas fa-plus mr-2"></i> Create Purchase Order
            </a>
        </div>
        @endforelse
    </div>

    @if($orders->hasPages())
    <div class="flex justify-center">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
