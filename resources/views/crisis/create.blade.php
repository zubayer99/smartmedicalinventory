@extends('layouts.app')

@section('title', 'Report Emergency - Smart Medical Inventory')
@section('page-title', 'Report Emergency')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6 border-l-4 border-red-600">
        <h2 class="text-xl font-bold mb-4 text-red-600 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> Report a Crisis Event
        </h2>
        <p class="mb-6 text-sm text-slate-500">
            Please provide accurate details. This will trigger immediate notifications to relevant departments and safety officers.
        </p>
        
        <form action="{{ route('crisis.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Event Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g., Fire in West Wing, Chemical Spill..." required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Severity Level</label>
                    <select name="severity" class="form-control" required>
                        <option value="low">Low (Monitoring required)</option>
                        <option value="medium" selected>Medium (Action needed)</option>
                        <option value="high">High (Immediate response)</option>
                        <option value="critical">Critical (Evacuation/Lockdown)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Location</label>
                    <input type="text" name="location" class="form-control" placeholder="e.g., Lab 3, Ward B..." required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Detailed Description</label>
                <textarea name="description" rows="4" class="form-control" placeholder="Describe the situation, potential hazards, and current status..." required></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('crisis.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary bg-red-600 hover:bg-red-700 border-red-600">
                    <i class="fas fa-paper-plane mr-2"></i> Submit Report
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
