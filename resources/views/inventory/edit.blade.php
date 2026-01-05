@extends('layouts.app')

@section('title', 'Edit Item - Smart Medical Inventory')
@section('page-title', 'Edit Inventory Item')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('inventory.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Inventory
        </a>
    </div>

    <div class="card">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700">
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Edit Item: {{ $item->item_name }}</h3>
            <p class="text-sm text-slate-500 mt-1">Update item properties.</p>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('inventory.update', $item->id) }}">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <h4 class="text-sm uppercase tracking-wider text-slate-500 font-bold mb-4 border-b pb-2">Basic Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="item_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Item Name <span class="text-red-500">*</span></label>
                        <input type="text" name="item_name" id="item_name" class="form-control" value="{{ old('item_name', $item->item_name) }}" required>
                        @error('item_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="item_code" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Item Code/SKU <span class="text-red-500">*</span></label>
                        <input type="text" name="item_code" id="item_code" class="form-control" value="{{ old('item_code', $item->item_code) }}" required>
                        @error('item_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Category <span class="text-red-500">*</span></label>
                        <input type="text" name="category" id="category" class="form-control" value="{{ old('category', $item->category) }}" required>
                        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="has_critical" class="flex items-center gap-2 mt-8">
                            <input type="hidden" name="is_critical" value="0">
                            <input type="checkbox" name="is_critical" id="is_critical" value="1" class="rounded text-primary-600 focus:ring-primary-500" {{ old('is_critical', $item->is_critical) ? 'checked' : '' }}>
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Mark as Critical (ICU/ER)</span>
                        </label>
                    </div>
                </div>

                <!-- Stock & Pricing -->
                <h4 class="text-sm uppercase tracking-wider text-slate-500 font-bold mb-4 border-b pb-2">Stock & Pricing</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Current Quantity</label>
                        <div class="relative">
                            <input type="number" name="quantity" id="quantity" class="form-control bg-slate-100 text-slate-500 cursor-not-allowed" value="{{ $item->quantity }}" readonly>
                            <span class="absolute right-3 top-2.5 text-xs text-slate-400">Manage via Stock Ops</span>
                        </div>
                        <!-- Note: Quantity usually shouldn't be edited directly here to maintain audit trail, but checks allowed in controller? 
                             Controller validation says 'quantity' is NOT required for Update, so we can ignore it or leave it readonly. 
                             Looking at Controller update method: it does NOT validate/update 'quantity'. 
                             So we keep it readonly. -->
                    </div>

                    <div>
                        <label for="unit_of_measure" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Unit of Measure <span class="text-red-500">*</span></label>
                        <input type="text" name="unit_of_measure" id="unit_of_measure" class="form-control" value="{{ old('unit_of_measure', $item->unit_of_measure) }}" required>
                    </div>

                    <div>
                        <label for="unit_price" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Unit Price (৳) <span class="text-red-500">*</span></label>
                        <input type="number" name="unit_price" id="unit_price" class="form-control" value="{{ old('unit_price', $item->unit_price) }}" step="0.01" min="0" required>
                    </div>

                    <div>
                        <label for="minimum_stock_level" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Min. Stock Level <span class="text-red-500">*</span></label>
                        <input type="number" name="minimum_stock_level" id="minimum_stock_level" class="form-control" value="{{ old('minimum_stock_level', $item->minimum_stock_level) }}" min="0" required>
                    </div>
                </div>

                <!-- Supplier & Meta -->
                <h4 class="text-sm uppercase tracking-wider text-slate-500 font-bold mb-4 border-b pb-2">Supplier & Batch Info</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="supplier_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Supplier Name</label>
                        <input type="text" name="supplier_name" id="supplier_name" class="form-control" value="{{ old('supplier_name', $item->supplier_name) }}">
                    </div>

                    <div>
                        <label for="batch_number" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Batch Number</label>
                        <input type="text" name="batch_number" id="batch_number" class="form-control" value="{{ old('batch_number', $item->batch_number) }}">
                    </div>

                    <div>
                        <label for="manufacturing_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Manufacturing Date</label>
                        <input type="date" name="manufacturing_date" id="manufacturing_date" class="form-control" value="{{ old('manufacturing_date', optional($item->manufacturing_date)->format('Y-m-d')) }}">
                    </div>

                    <div>
                        <label for="expiry_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Expiry Date</label>
                        <input type="date" name="expiry_date" id="expiry_date" class="form-control" value="{{ old('expiry_date', optional($item->expiry_date)->format('Y-m-d')) }}">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="storage_location" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Storage Location</label>
                        <input type="text" name="storage_location" id="storage_location" class="form-control" value="{{ old('storage_location', $item->storage_location) }}">
                    </div>

                     <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description/Notes</label>
                        <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $item->description) }}</textarea>
                    </div>
                </div>

                <div class="pt-4 flex gap-4">
                    <button type="submit" class="flex-1 btn-primary">
                        <i class="fas fa-save mr-2"></i> Update Item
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
