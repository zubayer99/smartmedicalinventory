@extends('layouts.app')

@section('title', 'Transfer Stock - Smart Medical Inventory')
@section('page-title', 'Transfer Stock')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('inventory.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Inventory
        </a>
        <a href="{{ route('stock.transfers') }}" class="btn-secondary text-sm">
            <i class="fas fa-history mr-2"></i> History
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700" x-data="itemSelector()">
        <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-exchange-alt text-indigo-600"></i> Transfer Stock
            </h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Move inventory to another hospital or location</p>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('stock.transfer') }}">
                @csrf

                <div class="space-y-6">
                    <!-- Searchable Dropdown -->
                    <div class="relative">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Select Item <span class="text-red-500">*</span></label>
                        <input type="hidden" name="inventory_item_id" x-model="selectedId" required>
                        
                        <div class="relative">
                            <input type="text" 
                                   x-model="search" 
                                   @input="selectedId = ''; selectedItem = null"
                                   @focus="open = true" 
                                   @click.away="open = false" 
                                   class="form-control pl-10" 
                                   placeholder="Search by name or code..."
                                   autocomplete="off">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-slate-400"></i>
                            </div>
                            <button type="button" 
                                    x-show="search" 
                                    @click="clearSelection()" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                               <i class="fas fa-times text-slate-400 hover:text-red-500"></i>
                            </button>
                        </div>

                        <!-- Dropdown List -->
                        <ul x-show="open && filteredItems.length > 0" 
                            x-transition
                            class="absolute z-10 w-full bg-white dark:bg-slate-800 shadow-lg max-h-60 rounded-lg mt-1 py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm border border-slate-100 dark:border-slate-700"
                            style="display: none;">
                            <template x-for="item in filteredItems" :key="item.id">
                                <li @click="selectItem(item)" 
                                    class="cursor-pointer select-none relative py-3 pl-3 pr-9 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-900 dark:text-slate-200 border-b border-slate-50 dark:border-slate-700/50 last:border-0 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <span class="font-medium block" x-text="item.item_name"></span>
                                            <span class="text-xs text-slate-500" x-text="item.item_code"></span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs font-semibold bg-slate-100 dark:bg-slate-600 px-2 py-1 rounded text-slate-600 dark:text-slate-300" x-text="item.quantity + ' ' + item.unit"></span>
                                        </div>
                                    </div>
                                </li>
                            </template>
                        </ul>
                         <div x-show="open && filteredItems.length === 0" class="absolute z-10 w-full bg-white dark:bg-slate-800 shadow-lg rounded-lg mt-1 p-4 text-center text-slate-500 text-sm border border-slate-100 dark:border-slate-700" style="display: none;">
                            No items found.
                        </div>
                    </div>

                    <!-- Selected Item Details -->
                    <div x-show="selectedItem" x-transition class="p-4 bg-primary-50 dark:bg-slate-700/50 rounded-lg border border-primary-100 dark:border-slate-600" style="display: none;">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-primary-600 dark:text-slate-400 uppercase tracking-wider font-semibold">Available Stock</p>
                                <p class="text-lg font-bold text-primary-700 dark:text-white" x-text="selectedItem ? selectedItem.quantity : '-'">-</p>
                            </div>
                            <div>
                                <p class="text-xs text-primary-600 dark:text-slate-400 uppercase tracking-wider font-semibold">Unit</p>
                                <p class="text-lg font-bold text-primary-700 dark:text-white" x-text="selectedItem ? selectedItem.unit : '-'">-</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Quantity to Transfer <span class="text-red-500">*</span></label>
                        <input type="number" 
                               name="quantity" 
                               id="quantity" 
                               class="form-control" 
                               min="1" 
                               :max="selectedItem ? selectedItem.quantity : ''"
                               required
                               placeholder="Enter quantity">
                    </div>

                    <div>
                        <label for="transfer_to" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Transfer To (Hospital/Location) <span class="text-red-500">*</span></label>
                        <input type="text" 
                               name="transfer_to" 
                               id="transfer_to" 
                               class="form-control" 
                               required
                               placeholder="e.g., Chittagong Medical College Hospital">
                        <p class="text-xs text-slate-500 mt-1">Enter the name of the destination.</p>
                    </div>

                    <div>
                        <label for="reference_number" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Reference/Tracking Number</label>
                        <input type="text" 
                               name="reference_number" 
                               id="reference_number" 
                               class="form-control"
                               placeholder="e.g., TR-2024-001">
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Transfer Notes</label>
                        <textarea name="notes" 
                                  id="notes" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Add reason, special instructions, or notes..."></textarea>
                    </div>

                    <div class="p-4 bg-amber-50 text-amber-800 border-l-4 border-amber-500 rounded-r-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium animate-pulse">Important Note</h3>
                                <div class="mt-1 text-sm">
                                    This will create a pending transfer request. The stock will be deducted from your inventory immediately.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex gap-4">
                        <button type="submit" class="flex-1 btn-primary bg-cyan-600 hover:bg-cyan-700 focus:ring-cyan-500 shadow-cyan-500/20">
                            <i class="fas fa-paper-plane mr-2"></i> Create Transfer
                        </button>
                        <a href="{{ route('inventory.index') }}" class="btn-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function itemSelector() {
        return {
            open: false,
            search: '',
            selectedId: '',
            selectedItem: null,
            items: @json($items),
            get filteredItems() {
                if (this.search === '') return this.items;
                return this.items.filter(item => {
                    return item.item_name.toLowerCase().includes(this.search.toLowerCase()) || 
                           item.item_code.toLowerCase().includes(this.search.toLowerCase());
                });
            },
            selectItem(item) {
                this.selectedId = item.id;
                this.selectedItem = item;
                this.search = item.item_name;
                this.open = false;
            },
            clearSelection() {
                this.selectedId = '';
                this.selectedItem = null;
                this.search = '';
                this.open = false;
            }
        }
    }
</script>
@endsection

