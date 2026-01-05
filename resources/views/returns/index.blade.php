@extends('layouts.app')

@section('title', 'Returns Management - Smart Medical Inventory')
@section('page-title', 'Return Requests')

@section('content')
<div class="grid grid-cols-1 gap-6">
    <!-- Actions Bar -->
    <div class="flex justify-between items-center mb-2">
        <div></div>
        <a href="{{ route('returns.create') }}" class="btn-primary">
            <i class="fas fa-undo mr-2"></i> New Return Request
        </a>
    </div>

    <!-- Returns Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Item</th>
                        <th class="px-6 py-3">Qty</th>
                        <th class="px-6 py-3">Reason</th>
                        <th class="px-6 py-3">Requested By</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($returns as $return)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800">
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">
                                {{ $return->inventoryItem->name ?? 'Unknown Item' }}
                            </td>
                            <td class="px-6 py-4 font-bold">{{ $return->quantity }}</td>
                            <td class="px-6 py-4">
                                <div class="text-slate-900 dark:text-white">{{ $return->reason }}</div>
                                @if($return->comments)
                                    <div class="text-xs italic text-slate-400">{{ Str::limit($return->comments, 30) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">{{ $return->user->name ?? 'Unknown' }}</td>
                            <td class="px-6 py-4">{{ $return->created_at->format('d M, Y') }}</td>
                            <td class="px-6 py-4">
                                @if($return->status === 'pending')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Pending</span>
                                @elseif($return->status === 'approved')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Approved</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Rejected</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($return->status === 'pending' && auth()->user()->hasRole(['admin', 'superadmin']))
                                    <div class="flex justify-end gap-2">
                                        <form action="{{ route('returns.approve', $return->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-800 font-bold text-xs border border-green-200 bg-green-50 px-2 py-1 rounded" title="Approve & Restock">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('returns.reject', $return->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-xs border border-red-200 bg-red-50 px-2 py-1 rounded" title="Reject">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                @elseif($return->status !== 'pending')
                                    <div class="text-xs text-slate-400">
                                        {{ ucfirst($return->status) }} by {{ $return->action_by }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">No return records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $returns->links() }}
        </div>
    </div>
</div>
@endsection
