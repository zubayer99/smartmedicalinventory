@extends('layouts.app')

@section('title', 'Return Item - Smart Medical Inventory')
@section('page-title', 'Return Item')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <h2 class="text-xl font-bold mb-4 text-slate-800 dark:text-white">Submit Return Request</h2>
        
        <form action="{{ route('returns.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Item to Return</label>
                <select name="inventory_item_id" class="form-control" required>
                    <option value="">Select Item</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (Available: {{ $item->quantity }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Quantity</label>
                <input type="number" name="quantity" min="1" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Reason for Return</label>
                <select name="reason" class="form-control" required>
                    <option value="Defective/Damaged">Defective/Damaged</option>
                    <option value="Expired">Expired</option>
                    <option value="Ordered by Mistake">Ordered by Mistake</option>
                    <option value="Wrong Item Received">Wrong Item Received</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Comments/Details</label>
                <textarea name="comments" rows="3" class="form-control" placeholder="Provide additional details..."></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('returns.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Submit Request</button>
            </div>
        </form>
    </div>
</div>
@endsection
