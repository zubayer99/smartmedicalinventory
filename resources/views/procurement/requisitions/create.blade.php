@extends('layouts.app')

@section('title', 'Submit Requisition - Smart Medical Inventory')
@section('page-title', 'Submit Purchase Requisition')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('procurement.requisitions.index') }}" class="inline-flex items-center text-slate-500 hover:text-primary-600 transition-all duration-200 group">
            <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> 
            <span class="font-medium">Back to My Requisitions</span>
        </a>
    </div>

    <!-- Premium Header Card -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 p-8 mb-6 shadow-2xl shadow-indigo-500/30">
        <div class="absolute inset-0 bg-grid-white/10"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-4 mb-3">
                <div class="h-14 w-14 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-file-invoice text-2xl text-white"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-white">New Supply Request</h3>
                    <p class="text-indigo-100 text-sm">Request items that are out of stock or in high demand</p>
                </div>
            </div>
        </div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Premium Form Card -->
    <div class="card overflow-hidden border-2 border-slate-100 dark:border-slate-700">
        <div class="p-8">
            <form method="POST" action="{{ route('procurement.requisitions.store') }}" x-data="{ priority: 'medium' }">
                @csrf

                <div class="space-y-6">
                    <!-- Item Name -->
                    <div class="group">
                        <label for="item_name" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                            Item Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-box text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                            </div>
                            <input type="text" 
                                   name="item_name" 
                                   id="item_name" 
                                   class="form-control pl-12 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all" 
                                   required 
                                   placeholder="e.g., Insulin Vials, N95 Masks, Surgical Gloves">
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="group">
                        <label for="quantity" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                            Quantity Requested <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-hashtag text-slate-400 group-focus-within:text-primary-500 transition-colors"></i>
                            </div>
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity" 
                                   class="form-control pl-12 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all" 
                                   min="1" 
                                   required 
                                   placeholder="Enter amount">
                        </div>
                    </div>

                    <!-- Priority Level with Visual Indicators -->
                    <div>
                        <label for="priority" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">
                            Priority Level <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="priority" value="low" x-model="priority" class="peer sr-only">
                                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-slate-500 peer-checked:bg-slate-50 dark:peer-checked:bg-slate-800 transition-all hover:shadow-md">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                                            <i class="fas fa-minus text-slate-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 dark:text-white">Low</div>
                                            <div class="text-xs text-slate-500">Routine Stock</div>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer">
                                <input type="radio" name="priority" value="medium" x-model="priority" class="peer sr-only" checked>
                                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-blue-500 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-900/20 transition-all hover:shadow-md">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                                            <i class="fas fa-equals text-blue-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 dark:text-white">Medium</div>
                                            <div class="text-xs text-slate-500">Normal Priority</div>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer">
                                <input type="radio" name="priority" value="high" x-model="priority" class="peer sr-only">
                                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-amber-500 peer-checked:bg-amber-50 dark:peer-checked:bg-amber-900/20 transition-all hover:shadow-md">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center">
                                            <i class="fas fa-exclamation text-amber-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 dark:text-white">High</div>
                                            <div class="text-xs text-slate-500">Urgent Requirement</div>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer">
                                <input type="radio" name="priority" value="emergency" x-model="priority" class="peer sr-only">
                                <div class="p-4 rounded-xl border-2 border-slate-200 dark:border-slate-700 peer-checked:border-red-500 peer-checked:bg-red-50 dark:peer-checked:bg-red-900/20 transition-all hover:shadow-md animate-pulse">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-red-100 dark:bg-red-900/50 flex items-center justify-center">
                                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 dark:text-white">Emergency</div>
                                            <div class="text-xs text-slate-500">Critical Stockout</div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="group">
                        <label for="notes" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                            Reason / Notes
                        </label>
                        <textarea name="notes" 
                                  id="notes" 
                                  class="form-control focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all" 
                                  rows="4"
                                  placeholder="Add any specific requirements, reasons, or special instructions for this request..."></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-6 flex gap-4">
                        <button type="submit" class="flex-1 inline-flex items-center justify-center px-6 py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg shadow-indigo-500/30 font-semibold group">
                            <i class="fas fa-paper-plane mr-2 group-hover:translate-x-0.5 transition-transform"></i> 
                            Submit Request
                        </button>
                        <a href="{{ route('procurement.requisitions.index') }}" class="px-6 py-3.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all duration-200 font-semibold inline-flex items-center justify-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Card -->
    <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-slate-800 dark:to-slate-700 rounded-xl border border-blue-100 dark:border-slate-600">
        <div class="flex gap-3">
            <div class="flex-shrink-0">
                <div class="h-10 w-10 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                    <i class="fas fa-info-circle text-blue-600"></i>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 dark:text-white mb-1">Processing Timeline</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400">Your requisition will be reviewed by the administrative team within 24-48 hours. Emergency requests are prioritized and typically processed within 4 hours.</p>
            </div>
        </div>
    </div>
</div>
@endsection
