@extends('layouts.app')

@section('title', 'Add New Item - Smart Medical Inventory')
@section('page-title', 'Add New Inventory Item')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('inventory.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Inventory
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700">
        <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-plus-square text-indigo-600"></i> Add New Inventory Item
            </h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Define properties for a new inventory item</p>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('inventory.store') }}">
                @csrf

                <!-- Basic Information -->
                <h4 class="text-sm uppercase tracking-wider text-slate-500 font-bold mb-4 border-b pb-2">Basic Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="item_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Item Name <span class="text-red-500">*</span></label>
                        <input type="text" name="item_name" id="item_name" class="form-control" value="{{ old('item_name') }}" required placeholder="e.g., Paracetamol 500mg">
                        @error('item_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="item_code" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Item Code/SKU <span class="text-red-500">*</span></label>
                        <input type="text" name="item_code" id="item_code" class="form-control" value="{{ old('item_code') }}" required placeholder="e.g., MED-001">
                        @error('item_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Category <span class="text-red-500">*</span></label>
                        <input type="text" name="category" id="category" class="form-control" value="{{ old('category') }}" required placeholder="e.g., Tablets, Syrups, Surgical">
                        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="has_critical" class="flex items-center gap-2 mt-8">
                            <input type="hidden" name="is_critical" value="0">
                            <input type="checkbox" name="is_critical" id="is_critical" value="1" class="rounded text-primary-600 focus:ring-primary-500" {{ old('is_critical') ? 'checked' : '' }}>
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Mark as Critical (ICU/ER)</span>
                        </label>
                    </div>
                </div>

                <!-- Stock & Pricing -->
                <h4 class="text-sm uppercase tracking-wider text-slate-500 font-bold mb-4 border-b pb-2">Stock & Pricing</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Initial Quantity <span class="text-red-500">*</span></label>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', 0) }}" min="0" required>
                    </div>

                    <div>
                        <label for="unit_of_measure" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Unit of Measure <span class="text-red-500">*</span></label>
                        <input type="text" name="unit_of_measure" id="unit_of_measure" class="form-control" value="{{ old('unit_of_measure') }}" required placeholder="e.g., Box, pcs, strips">
                    </div>

                    <div>
                        <label for="unit_price" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Unit Price (৳) <span class="text-red-500">*</span></label>
                        <input type="number" name="unit_price" id="unit_price" class="form-control" value="{{ old('unit_price') }}" step="0.01" min="0" required>
                    </div>

                    <div>
                        <label for="minimum_stock_level" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Min. Stock Level <span class="text-red-500">*</span></label>
                        <input type="number" name="minimum_stock_level" id="minimum_stock_level" class="form-control" value="{{ old('minimum_stock_level', 10) }}" min="0" required>
                        <p class="text-xs text-slate-500 mt-1">Triggers low stock alert.</p>
                    </div>
                </div>

                <!-- Supplier & Meta -->
                <h4 class="text-sm uppercase tracking-wider text-slate-500 font-bold mb-4 border-b pb-2">Supplier & Batch Info</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="supplier_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Supplier Name</label>
                        <input type="text" name="supplier_name" id="supplier_name" class="form-control" value="{{ old('supplier_name') }}">
                    </div>

                    <div>
                        <label for="batch_number" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Batch Number</label>
                        <input type="text" name="batch_number" id="batch_number" class="form-control" value="{{ old('batch_number') }}">
                    </div>

                    <div>
                        <label for="manufacturing_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Manufacturing Date</label>
                        <input type="date" name="manufacturing_date" id="manufacturing_date" class="form-control" value="{{ old('manufacturing_date') }}">
                    </div>

                    <div>
                        <label for="expiry_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Expiry Date</label>
                        <input type="date" name="expiry_date" id="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="storage_location" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Storage Location</label>
                        <input type="text" name="storage_location" id="storage_location" class="form-control" value="{{ old('storage_location') }}" placeholder="e.g., Shelf A-12, Fridge 2">
                    </div>

                     <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description/Notes</label>
                        <textarea name="description" id="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="pt-4 flex gap-4">
                    <button type="submit" class="flex-1 btn-primary">
                        <i class="fas fa-save mr-2"></i> Create Item
                    </button>
                    <a href="{{ route('inventory.index') }}" class="btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
