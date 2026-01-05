@extends('layouts.app')

@section('title', 'Manage Requisitions - Smart Medical Inventory')
@section('page-title', 'Administrative Requisition Management')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center text-white p-6 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 shadow-lg shadow-indigo-200 dark:shadow-none">
        <div>
            <h2 class="text-2xl font-bold">Pending Approval Feed</h2>
            <p class="opacity-90">Review and act on supply requests from hospital staff.</p>
        </div>
        <div class="flex gap-4">
            <div class="bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm">
                <span class="text-xs uppercase font-bold block opacity-70">Total Requisitions</span>
                <span class="text-xl font-bold">{{ $requisitions->total() }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Requester</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Item & Details</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Priority</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($requisitions as $req)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold text-xs mr-3">
                                    {{ substr($req->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-slate-800 dark:text-white">{{ $req->user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $req->user->department }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-slate-800 dark:text-white">{{ $req->item_name }}</div>
                            <div class="text-xs text-slate-500">Qty: {{ $req->quantity }} | Requested: {{ $req->created_at->diffForHumans() }}</div>
                            @if($req->notes)
                            <div class="text-xs text-slate-400 mt-1 italic">"{{ Str::limit($req->notes, 50) }}"</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                             @php
                                $priorityClasses = [
                                    'low' => 'bg-slate-100 text-slate-700',
                                    'medium' => 'bg-blue-100 text-blue-700',
                                    'high' => 'bg-amber-100 text-amber-700',
                                    'emergency' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $priorityClasses[$req->priority] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ ucfirst($req->priority) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-slate-100 text-slate-700',
                                    'approved' => 'bg-emerald-100 text-emerald-700',
                                    'rejected' => 'bg-rose-100 text-rose-700',
                                    'ordered' => 'bg-indigo-100 text-indigo-700',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusClasses[$req->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($req->status === 'pending')
                            <div class="flex gap-2" x-data="{ open: false, action: '' }">
                                <button @click="open = true; action = 'approved'" class="text-emerald-600 hover:text-emerald-800 text-xs font-bold uppercase tracking-wider">
                                    Approve
                                </button>
                                <span class="text-slate-300">|</span>
                                <button @click="open = true; action = 'rejected'" class="text-rose-600 hover:text-rose-800 text-xs font-bold uppercase tracking-wider">
                                    Reject
                                </button>

                                <!-- Action Modal -->
                                <template x-if="open">
                                    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <div class="fixed inset-0 bg-slate-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="open = false"></div>
                                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                            <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                                <form method="POST" action="{{ route('procurement.requisitions.update', $req->id) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" :value="action">
                                                    <div class="p-6">
                                                        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
                                                            Confirm <span x-text="action" class="capitalize"></span>
                                                        </h3>
                                                        <div class="mb-4">
                                                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Admin Notes (Optional)</label>
                                                            <textarea name="admin_notes" class="form-control" rows="3" placeholder="Explain the decision..."></textarea>
                                                        </div>
                                                        <div class="flex justify-end gap-3">
                                                            <button type="button" @click="open = false" class="btn-secondary">Cancel</button>
                                                            <button type="submit" class="btn-primary" :class="action === 'approved' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700'">
                                                                Submit <span x-text="action" class="capitalize"></span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            @elseif($req->admin_notes)
                            <span class="text-xs text-slate-400 italic">{{ Str::limit($req->admin_notes, 20) }}</span>
                            @else
                            <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                            No requisitions found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($requisitions->hasPages())
        <div class="p-4 border-t border-slate-100 dark:border-slate-700">
            {{ $requisitions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
