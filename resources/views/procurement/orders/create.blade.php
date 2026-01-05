@extends('layouts.app')

@section('title', 'Create Purchase Order - Smart Medical Inventory')
@section('page-title', 'Create Purchase Order')

@section('content')
<div class="max-w-5xl mx-auto" x-data="orderForm()">
    <div class="mb-6">
        <a href="{{ route('procurement.orders.index') }}" class="inline-flex items-center text-slate-500 hover:text-primary-600 transition-all duration-200 group">
            <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> 
            <span class="font-medium">Back to Purchase Orders</span>
        </a>
    </div>

    <!-- Premium Header -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-600 via-blue-600 to-indigo-600 p-8 mb-6 shadow-2xl shadow-cyan-500/30">
        <div class="absolute inset-0 bg-grid-white/10"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-4 mb-3">
                <div class="h-16 w-16 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-3xl text-white"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-white">New Purchase Order</h3>
                    <p class="text-cyan-100 text-sm">Create a formal order from approved requisitions or add custom items</p>
                </div>
            </div>
        </div>
        <div class="absolute -bottom-6 -right-6 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <form method="POST" action="{{ route('procurement.orders.store') }}">
        @csrf

        <div class="grid grid-cols-3 gap-6">
            <!-- Main Form -->
            <div class="col-span-2 space-y-6">
                <!-- Supplier Selection -->
                <div class="card border-2 border-slate-100 dark:border-slate-700">
                    <div class="p-6">
                        <h4 class="text-lg font-bold text-slate-800 dark:text-white mb-4 flex items-center">
                            <i class="fas fa-truck mr-2 text-primary-600"></i>
                            Supplier Information
                        </h4>
                        <div class="space-y-4">
                            <div>
                                <label for="supplier_id" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                                    Select Supplier <span class="text-red-500">*</span>
                                </label>
                                <select name="supplier_id" id="supplier_id" class="form-control" required x-model="supplierId">
                                    <option value="">Choose a supplier...</option>
                                    @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }} - {{ $supplier->hospital_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="expected_delivery_date" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                                    Expected Delivery Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="expected_delivery_date" id="expected_delivery_date" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                                    Order Notes
                                </label>
                                <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Special instructions, delivery requirements, etc..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card border-2 border-slate-100 dark:border-slate-700">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-bold text-slate-800 dark:text-white flex items-center">
                                <i class="fas fa-boxes mr-2 text-primary-600"></i>
                                Order Items
                            </h4>
                            <button type="button" @click="addItem()" class="text-sm font-bold text-primary-600 hover:text-primary-700 uppercase tracking-wider">
                                <i class="fas fa-plus mr-1"></i> Add Item
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(item, index) in items" :key="index">
                                <div class="p-4 bg-slate-50 dark:bg-slate-800 rounded-xl border-2 border-slate-200 dark:border-slate-700">
                                    <div class="grid grid-cols-12 gap-3 items-start">
                                        <div class="col-span-5">
                                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Item Name</label>
                                            <input type="text" :name="'items['+index+'][item_name]'" x-model="item.item_name" class="form-control text-sm" required placeholder="e.g., Surgical Gloves">
                                        </div>
                                        <div class="col-span-2">
                                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Quantity</label>
                                            <input type="number" :name="'items['+index+'][quantity]'" x-model="item.quantity" @input="calculateSubtotal(index)" class="form-control text-sm" min="1" required>
                                        </div>
                                        <div class="col-span-2">
                                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Unit Price (৳)</label>
                                            <input type="number" :name="'items['+index+'][unit_price]'" x-model="item.unit_price" @input="calculateSubtotal(index)" class="form-control text-sm" min="0" step="0.01" required>
                                        </div>
                                        <div class="col-span-2">
                                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Subtotal</label>
                                            <div class="px-3 py-2 bg-slate-100 dark:bg-slate-700 rounded-lg text-sm font-bold text-slate-800 dark:text-white">
                                                ৳<span x-text="item.subtotal.toFixed(2)"></span>
                                            </div>
                                        </div>
                                        <div class="col-span-1 flex items-end">
                                            <button type="button" @click="removeItem(index)" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <input type="hidden" :name="'items['+index+'][requisition_id]'" x-model="item.requisition_id">
                                </div>
                            </template>

                            <div x-show="items.length === 0" class="text-center py-8 text-slate-500">
                                <i class="fas fa-box-open text-4xl mb-2"></i>
                                <p>No items added yet. Click "Add Item" to start building your order.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approved Requisitions -->
                @if($approvedRequisitions->count() > 0)
                <div class="card border-2 border-emerald-100 dark:border-emerald-900/50 bg-emerald-50/30 dark:bg-emerald-900/10">
                    <div class="p-6">
                        <h4 class="text-lg font-bold text-slate-800 dark:text-white mb-3 flex items-center">
                            <i class="fas fa-check-circle mr-2 text-emerald-600"></i>
                            Approved Requisitions
                        </h4>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Click to add approved requisitions to this order</p>
                        <div class="space-y-2">
                            @foreach($approvedRequisitions as $req)
                            <div class="p-3 bg-white dark:bg-slate-800 rounded-lg border border-emerald-200 dark:border-emerald-800 hover:shadow-md transition-all cursor-pointer" @click="addRequisition({{ $req->id }}, '{{ $req->item_name }}', {{ $req->quantity }})">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="font-bold text-slate-800 dark:text-white">{{ $req->item_name }}</span>
                                        <span class="text-sm text-slate-500 ml-2">Qty: {{ $req->quantity }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Requested by {{ $req->user->name }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Order Summary Sidebar -->
            <div class="col-span-1">
                <div class="card border-2 border-slate-100 dark:border-slate-700 sticky top-6">
                    <div class="p-6">
                        <h4 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Order Summary</h4>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-400">Items</span>
                                <span class="font-bold text-slate-800 dark:text-white" x-text="items.length"></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-400">Total Units</span>
                                <span class="font-bold text-slate-800 dark:text-white" x-text="totalQuantity"></span>
                            </div>
                            <div class="border-t border-slate-200 dark:border-slate-700 pt-3">
                                <div class="flex justify-between">
                                    <span class="font-bold text-slate-800 dark:text-white">Total Amount</span>
                                    <span class="text-2xl font-bold text-primary-600">৳<span x-text="totalAmount.toFixed(2)"></span></span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <button type="submit" class="w-full btn-primary bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-700 hover:to-blue-700 py-3">
                                <i class="fas fa-check mr-2"></i> Create Order
                            </button>
                            <a href="{{ route('procurement.orders.index') }}" class="block w-full text-center px-4 py-3 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700 transition-all font-semibold">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function orderForm() {
    return {
        supplierId: '',
        items: [],
        
        get totalQuantity() {
            return this.items.reduce((sum, item) => sum + parseInt(item.quantity || 0), 0);
        },
        
        get totalAmount() {
            return this.items.reduce((sum, item) => sum + parseFloat(item.subtotal || 0), 0);
        },
        
        addItem() {
            this.items.push({
                item_name: '',
                quantity: 1,
                unit_price: 0,
                subtotal: 0,
                requisition_id: null
            });
        },
        
        addRequisition(reqId, itemName, quantity) {
            this.items.push({
                item_name: itemName,
                quantity: quantity,
                unit_price: 0,
                subtotal: 0,
                requisition_id: reqId
            });
        },
        
        removeItem(index) {
            this.items.splice(index, 1);
        },
        
        calculateSubtotal(index) {
            const item = this.items[index];
            item.subtotal = (parseFloat(item.quantity) || 0) * (parseFloat(item.unit_price) || 0);
        }
    }
}
</script>
@endsection
