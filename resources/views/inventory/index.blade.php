@extends('layouts.app')

@section('title', 'Inventory - Smart Medical Inventory')
@section('page-title', 'Inventory Management')

@section('content')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700">
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-boxes text-indigo-600"></i> Inventory Management
            </h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Manage all medical supplies and equipment</p>
        </div>
        <div class="flex gap-2">
            @if(auth()->user()->hasRole(['admin', 'superadmin']))
            <a href="{{ route('inventory.create') }}" class="btn-primary">
                <i class="fas fa-plus mr-2"></i> Add New Item
            </a>
            @endif
        </div>
    </div>

    <div class="p-6">
        <!-- Search and Filter -->
        <form method="GET" action="{{ route('inventory.index') }}" id="search-form" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Search</label>
                <div class="relative flex gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-slate-400"></i>
                        </div>
                        <input type="text" 
                               name="search" 
                               id="search"
                               class="form-control pl-10" 
                               placeholder="Search by name, code, or category..." 
                               value="{{ request('search') }}">
                    </div>
                    <button type="button" onclick="startScanner()" class="btn-secondary px-3" title="Scan QR Code">
                        <i class="fas fa-qrcode"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Category</label>
                <select name="category" id="category" class="form-control">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="stock_status" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Status</label>
                <select name="stock_status" id="stock_status" class="form-control">
                    <option value="">All Status</option>
                    <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock</option>
                    <option value="expiring" {{ request('stock_status') === 'expiring' ? 'selected' : '' }}>Expiring Soon</option>
                    <option value="expired" {{ request('stock_status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="critical" {{ request('stock_status') === 'critical' ? 'selected' : '' }}>Critical (ICU/ER)</option>
                </select>
            </div>
            
            <div class="md:col-span-4 flex justify-end gap-2">
                <a href="{{ route('inventory.index') }}" class="btn-secondary">
                    <i class="fas fa-redo mr-2"></i> Reset
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-filter mr-2"></i> Apply Filters
                </button>
            </div>
        </form>

        <!-- Inventory Table -->
        <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th scope="col" class="px-6 py-3">Item Code</th>
                        <th scope="col" class="px-6 py-3">Item Name</th>
                        <th scope="col" class="px-6 py-3">Category</th>
                        <th scope="col" class="px-6 py-3">Quantity</th>
                        <th scope="col" class="px-6 py-3">Min Level</th>
                        <th scope="col" class="px-6 py-3">Unit Price</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($items as $item)
                    <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50">
                        <td class="px-6 py-4 font-mono font-medium text-slate-900 dark:text-white">{{ $item->item_code }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-900 dark:text-white">{{ $item->item_name }}</div>
                            @if($item->is_critical)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 mt-1">
                                    <i class="fas fa-heartbeat"></i> Critical
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $item->category }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $item->quantity }}</span> 
                            <span class="text-xs text-slate-400">{{ $item->unit_of_measure }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $item->minimum_stock_level }}</td>
                        <td class="px-6 py-4">৳{{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-6 py-4">
                            @if($item->is_expired)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full dark:bg-red-900/30 dark:text-red-300">Expired</span>
                            @elseif($item->is_expiring)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-yellow-800 bg-yellow-100 rounded-full dark:bg-yellow-900/30 dark:text-yellow-300">Expiring</span>
                            @elseif($item->is_low_stock)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-orange-800 bg-orange-100 rounded-full dark:bg-orange-900/30 dark:text-orange-300">Low Stock</span>
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full dark:bg-green-900/30 dark:text-green-300">Good</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('inventory.show', $item->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->hasRole(['admin', 'superadmin']))
                                <a href="{{ route('inventory.edit', $item->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-500">
                                <i class="fas fa-box-open text-4xl mb-3 text-slate-300"></i>
                                <p class="text-base font-medium text-slate-900 dark:text-white">No inventory items found</p>
                                <p class="text-sm mt-1 mb-4">Try adjusting your filters or add a new item.</p>
                                @if(auth()->user()->hasRole(['admin', 'superadmin']))
                                <a href="{{ route('inventory.create') }}" class="btn-primary btn-sm">
                                    <i class="fas fa-plus mr-2"></i> Add First Item
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($items->hasPages())
        <div class="mt-6">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</div>

<!-- QR Scanner Modal -->
<div id="qr-modal" class="fixed inset-0 z-50 hidden" style="background-color: rgba(0,0,0,0.8);">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl w-full max-w-lg overflow-hidden relative">
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Scan QR Code</h3>
                <button onclick="stopScanner()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4">
                <div id="reader" style="width: 100%;"></div>
            </div>
            <div class="p-4 text-center text-sm text-slate-500">
                Point camera at an item barcode or QR code
            </div>
        </div>
    </div>
</div>

<script>
    let html5QrcodeScanner = null;

    function startScanner() {
        document.getElementById('qr-modal').classList.remove('hidden');
        
        if (html5QrcodeScanner === null) {
            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", { fps: 10, qrbox: 250 });
        }
        
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }

    function stopScanner() {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().then(() => {
                document.getElementById('qr-modal').classList.add('hidden');
            }).catch(error => {
                console.error("Failed to clear html5QrcodeScanner. ", error);
                document.getElementById('qr-modal').classList.add('hidden');
            });
        } else {
            document.getElementById('qr-modal').classList.add('hidden');
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        // Handle on success condition with the decoded text or result.
        console.log(`Scan result: ${decodedText}`, decodedResult);
        
        // Stop scanning
        stopScanner();

        // Populate search and submit
        document.getElementById('search').value = decodedText;
        document.getElementById('search-form').submit();
    }

    function onScanFailure(error) {
        // handle scan failure, usually better to ignore and keep scanning.
        // console.warn(`Code scan error = ${error}`);
    }
</script>
@endsection
