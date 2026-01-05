@extends('layouts.app')

@section('title', 'Transfer History - Smart Medical Inventory')
@section('page-title', 'Stock Transfer History')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Transfer Logs</h2>
            <p class="text-sm text-slate-500">History of stock movements between locations.</p>
        </div>
        <a href="{{ route('stock.transfer.form') }}" class="btn-primary">
            <i class="fas fa-exchange-alt mr-2"></i> New Transfer
        </a>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Item Details</th>
                        <th class="px-6 py-3">Route</th>
                        <th class="px-6 py-3">Quantity</th>
                        <th class="px-6 py-3">Initiated By</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($transfers as $transfer)
                    <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-slate-900 dark:text-white">{{ $transfer->created_at->format('d M, Y') }}</div>
                            <div class="text-xs text-slate-500">{{ $transfer->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-indigo-600 dark:text-indigo-400">{{ $transfer->inventoryItem->item_name }}</div>
                            <div class="text-xs text-slate-500 font-mono">{{ $transfer->inventoryItem->item_code }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 text-sm">
                                <span class="px-2 py-1 rounded bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 text-xs font-medium">
                                    {{ $transfer->transfer_from }}
                                </span>
                                <i class="fas fa-arrow-right text-slate-400 text-xs"></i>
                                <span class="px-2 py-1 rounded bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300 text-xs font-medium">
                                    {{ $transfer->transfer_to }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-800 dark:text-white">{{ $transfer->quantity }}</span>
                            <span class="text-xs text-slate-500">{{ $transfer->inventoryItem->unit_of_measure }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="h-6 w-6 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                                    {{ substr($transfer->user->name ?? 'U', 0, 1) }}
                                </div>
                                <span class="text-sm text-slate-600 dark:text-slate-300">{{ $transfer->user->name ?? 'System' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($transfer->status === 'completed' || $transfer->status === 'approved')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                    <i class="fas fa-check-circle text-[10px]"></i> {{ ucfirst($transfer->status) }}
                                </span>
                                @if($transfer->approved_at)
                                    <div class="text-[10px] text-slate-500 mt-1">
                                        By {{ $transfer->approver->name ?? 'Admin' }}
                                    </div>
                                @endif
                            @elseif($transfer->status === 'rejected')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                    <i class="fas fa-times-circle text-[10px]"></i> Rejected
                                </span>
                                @if($transfer->rejection_reason)
                                    <div class="text-[10px] text-red-500 mt-1" title="{{ $transfer->rejection_reason }}">
                                        Reason: {{ Str::limit($transfer->rejection_reason, 20) }}
                                    </div>
                                @endif
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                    <i class="fas fa-clock text-[10px]"></i> Pending
                                </span>
                                
                                @if(auth()->user()->hasRole(['superadmin', 'admin']))
                                <div class="flex items-center gap-2 mt-2" x-data="{ rejectOpen: false }">
                                    <!-- Approve Form -->
                                    <form action="{{ route('stock.transfer.approve', $transfer->id) }}" method="POST" onsubmit="return confirm('Approve this transfer?');">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-semibold underline">
                                            Approve
                                        </button>
                                    </form>

                                    <span class="text-slate-300">|</span>

                                    <!-- Reject Trigger -->
                                    <button @click="rejectOpen = true" class="text-red-600 hover:text-red-800 text-xs font-semibold underline">
                                        Reject
                                    </button>

                                    <!-- Reject Modal -->
                                    <div x-show="rejectOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;">
                                        <div @click.away="rejectOpen = false" class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl p-6 w-full max-w-sm">
                                            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Reject Transfer</h3>
                                            <form action="{{ route('stock.transfer.reject', $transfer->id) }}" method="POST">
                                                @csrf
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Reason</label>
                                                    <textarea name="rejection_reason" rows="3" class="w-full form-input" required placeholder="e.g., Incorrect destination"></textarea>
                                                </div>
                                                <div class="flex justify-end gap-3">
                                                    <button type="button" @click="rejectOpen = false" class="px-3 py-1.5 text-sm text-slate-600 hover:text-slate-800">Cancel</button>
                                                    <button type="submit" class="px-3 py-1.5 text-sm bg-red-600 text-white rounded hover:bg-red-700">Reject Request</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="h-12 w-12 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-exchange-alt text-slate-400 text-lg"></i>
                                </div>
                                <p class="text-base font-medium text-slate-900 dark:text-white">No transfers found</p>
                                <p class="text-sm">Stock transfers between locations will appear here.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transfers->hasPages())
        <div class="p-6 border-t border-slate-100 dark:border-slate-700">
            {{ $transfers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
