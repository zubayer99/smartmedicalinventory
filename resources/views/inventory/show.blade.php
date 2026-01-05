@extends('layouts.app')

@section('title', 'Item Details - Smart Medical Inventory')
@section('page-title', 'Item Details')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <a href="{{ route('inventory.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Inventory
        </a>
        
        <div class="flex gap-2">
            @if(auth()->user()->hasRole(['admin', 'superadmin']))
            <a href="{{ route('inventory.edit', $item->id) }}" class="btn-secondary">
                <i class="fas fa-edit mr-2"></i> Edit Item
            </a>
            <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this item?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 border border-red-200">
                    <i class="fas fa-trash mr-2"></i> Delete
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Key Info Card -->
        <div class="md:col-span-2 card">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-start">
                <div>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $item->item_name }}</h3>
                    <p class="text-sm font-mono text-slate-500 mt-1">{{ $item->item_code }}</p>
                </div>
                <div>
                    @if($item->is_expired)
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">Expired</span>
                    @elseif($item->is_expiring)
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">Expiring Soon</span>
                    @elseif($item->is_low_stock)
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300">Low Stock</span>
                    @else
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">In Stock</span>
                    @endif
                    
                    @if($item->is_critical)
                        <span class="ml-2 inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                            <i class="fas fa-heartbeat mr-1"></i> Critical
                        </span>
                    @endif
                </div>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Category</label>
                    <p class="text-base text-slate-800 dark:text-slate-200 font-medium">{{ $item->category }}</p>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Unit Price</label>
                    <p class="text-base text-slate-800 dark:text-slate-200 font-medium">৳{{ number_format($item->unit_price, 2) }}</p>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Description</label>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $item->description ?? 'No description provided.' }}</p>
                </div>
            </div>
        </div>

        <!-- Stock Status Card -->
        <div class="card bg-gradient-to-br from-primary-600 to-indigo-700 text-white border-none shadow-xl shadow-primary-500/20">
            <div class="p-6 h-full flex flex-col justify-center text-center">
                <p class="text-sm font-medium text-white/80 uppercase tracking-wider mb-2">Current Stock</p>
                <div class="text-5xl font-bold mb-2">{{ $item->quantity }}</div>
                <p class="text-lg text-white/90 font-medium">{{ $item->unit_of_measure }}</p>
                
                <div class="mt-8 pt-6 border-t border-white/20 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-white/70">Min Level</p>
                        <p class="text-lg font-bold">{{ $item->minimum_stock_level }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-white/70">Total Value</p>
                        <p class="text-lg font-bold">৳{{ number_format($item->quantity * $item->unit_price, 0) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Meta Details & Batch Info -->
    <div class="card mb-8">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700">
            <h4 class="text-lg font-bold text-slate-800 dark:text-white">Batch & Supplier Information</h4>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Supplier</label>
                <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $item->supplier_name ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Batch Number</label>
                <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $item->batch_number ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Mfg Date</label>
                <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $item->manufacturing_date ? $item->manufacturing_date->format('d M, Y') : '-' }}</p>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Expiry Date</label>
                <p class="text-sm font-medium {{ $item->is_expiring || $item->is_expired ? 'text-red-600' : 'text-slate-800 dark:text-slate-200' }}">
                    {{ $item->expiry_date ? $item->expiry_date->format('d M, Y') : '-' }}
                </p>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-500 font-semibold mb-1">Storage Location</label>
                <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $item->storage_location ?? '-' }}</p>
            </div>
            
            <div class="md:col-span-4 flex flex-col items-center justify-center pt-4 border-t border-slate-100 dark:border-slate-700">
                <div class="flex items-center gap-4">
                    <canvas id="barcode"></canvas>
                    <button onclick="printBarcode()" class="btn-secondary text-xs" title="Print Barcode">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JsBarcode Lib -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            JsBarcode("#barcode", "{{ $item->item_code }}", {
                format: "CODE128",
                lineColor: "#000",
                width: 2,
                height: 40,
                displayValue: true
            });
        });

        function printBarcode() {
            const canvas = document.getElementById('barcode');
            const win = window.open('', 'Print', 'height=400,width=600');
            win.document.write('<html><head><title>Print Label - {{ $item->item_name }}</title></head><body style="text-align:center; padding-top: 50px;">');
            win.document.write('<h3>{{ $item->item_name }}</h3>');
            win.document.write('<img src="' + canvas.toDataURL() + '" />');
            win.document.close();
            win.focus();
            setTimeout(() => { win.print(); win.close(); }, 500);
        }
    </script>

    <!-- Documents Section -->
    <div class="card mb-8">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
            <h4 class="text-lg font-bold text-slate-800 dark:text-white">Documents & Attachments</h4>
            @if(auth()->user()->hasRole(['superadmin', 'admin']))
                <button onclick="document.getElementById('upload-modal').classList.remove('hidden')" class="btn-secondary text-xs py-1.5">
                    <i class="fas fa-upload mr-1"></i> Upload
                </button>
            @endif
        </div>
        <div class="p-6">
            @if($item->documents->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($item->documents as $doc)
                        <div class="flex items-center p-3 border border-slate-200 dark:border-slate-700 rounded-lg hover:border-primary-500 transition-colors bg-slate-50 dark:bg-slate-800/50">
                            <div class="h-10 w-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mr-3 text-lg">
                                @if(in_array($doc->file_type, ['jpg', 'jpeg', 'png', 'gif']))
                                    <i class="fas fa-image"></i>
                                @elseif($doc->file_type === 'pdf')
                                    <i class="fas fa-file-pdf"></i>
                                @else
                                    <i class="fas fa-file-alt"></i>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-800 dark:text-white truncate" title="{{ $doc->file_name }}">
                                    {{ $doc->file_name }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ number_format($doc->file_size / 1024, 0) }} KB • {{ $doc->created_at->format('d M') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 ml-2">
                                <a href="{{ route('documents.download', $doc->id) }}" class="text-slate-400 hover:text-primary-600 transition-colors" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                @if(auth()->user()->hasRole(['superadmin', 'admin']))
                                    <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Delete this file?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-red-600 transition-colors" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6 text-slate-500">
                    <p class="mb-2"><i class="fas fa-folder-open text-2xl opacity-50"></i></p>
                    <p>No documents attached.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="upload-modal" class="fixed inset-0 z-50 hidden" style="background-color: rgba(0,0,0,0.5);">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl w-full max-w-md overflow-hidden relative" onclick="event.stopPropagation()">
                <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">Upload Document</h3>
                    <button onclick="document.getElementById('upload-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form action="{{ route('documents.store', $item->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Select File</label>
                        <input type="file" name="document" required class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                        <p class="text-xs text-slate-500 mt-1">PDF, Images, DOCX (Max 10MB)</p>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description (Optional)</label>
                        <textarea name="description" rows="2" class="form-input w-full" placeholder="e.g., Invoice #1234"></textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="document.getElementById('upload-modal').classList.add('hidden')" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Stock History -->
    <div class="card">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700">
            <h4 class="text-lg font-bold text-slate-800 dark:text-white">Stock History</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Types</th>
                        <th class="px-6 py-3">Quantity</th>
                        <th class="px-6 py-3">Performed By</th>
                        <th class="px-6 py-3">Reference/Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($item->stockTransactions()->latest()->take(10)->get() as $transaction)
                    <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $transaction->created_at->format('d M, H:i') }}</td>
                        <td class="px-6 py-4">
                            @if($transaction->transaction_type === 'add')
                                <span class="text-green-600 font-medium">Added</span>
                            @elseif($transaction->transaction_type === 'consume')
                                <span class="text-amber-600 font-medium">Consumed</span>
                            @elseif($transaction->transaction_type === 'transfer_out')
                                <span class="text-blue-600 font-medium">Transfer Out</span>
                            @elseif($transaction->transaction_type === 'transfer_in')
                                <span class="text-indigo-600 font-medium">Transfer In</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-bold">
                            @if(in_array($transaction->transaction_type, ['consume', 'transfer_out']))
                                <span class="text-red-600">-{{ $transaction->quantity }}</span>
                            @else
                                <span class="text-green-600">+{{ $transaction->quantity }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $transaction->user->name ?? 'System' }}</td>
                        <td class="px-6 py-4 max-w-xs truncate">
                            @if($transaction->reference_number)
                                <span class="font-mono text-xs bg-slate-100 px-1 py-0.5 rounded mr-1">{{ $transaction->reference_number }}</span>
                            @endif
                            <span class="text-xs">{{ $transaction->notes }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">No transactions recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
