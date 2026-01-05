@extends('layouts.app')

@section('title', 'Help & Support - Smart Medical Inventory')
@section('page-title', 'Help Center')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="card p-8 text-center bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
        <h2 class="text-3xl font-bold mb-2">How can we help you?</h2>
        <p class="text-blue-100 italic">Find answers to common questions about the Smart Medical Inventory system.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="card p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-4 border-b pb-2 flex items-center gap-2">
                <i class="fas fa-question-circle text-blue-500"></i> Common FAQ
            </h3>
            <div class="space-y-4">
                <details class="group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-slate-700 dark:text-slate-300">
                        <span>How to add new inventory items?</span>
                        <span class="transition group-open:rotate-180"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Go to the Inventory page and click the "Add Item" button (Admins only). Fill in the required details like name, category, and minimum stock levels.
                    </p>
                </details>
                <details class="group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-slate-700 dark:text-slate-300">
                        <span>How does the alert system work?</span>
                        <span class="transition group-open:rotate-180"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        The system automatically generates alerts when stock falls below minimum levels or when items are close to their expiry date. These are visible on the dashboard.
                    </p>
                </details>
                <details class="group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-slate-700 dark:text-slate-300">
                        <span>Can I export data?</span>
                        <span class="transition group-open:rotate-180"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Yes, use the "Export Center" in the sidebar to generate PDF reports of your current inventory and transaction history.
                    </p>
                </details>
            </div>
        </div>

        <div class="card p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-4 border-b pb-2 flex items-center gap-2">
                <i class="fas fa-headset text-green-500"></i> Contact Support
            </h3>
            <p class="text-sm text-slate-500 mb-6">If you need technical assistance, please reach out via the following channels:</p>
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase">Email Support</div>
                        <div class="text-sm font-medium">support@smartmedical.com</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-400 uppercase">Hotline</div>
                        <div class="text-sm font-medium">+880 123 456 789</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
