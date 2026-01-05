<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ session('dark_mode') ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Under Maintenance - Smart Medical Inventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 dark:bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="h-24 w-24 bg-blue-100 dark:bg-blue-900/30 text-blue-600 rounded-full flex items-center justify-center mx-auto text-4xl mb-4">
                <i class="fas fa-tools animate-bounce"></i>
            </div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Under Maintenance</h1>
            <p class="text-slate-500 dark:text-slate-400 leading-relaxed">
                The system is currently undergoing scheduled maintenance to improve our service. Most features are temporarily unavailable.
            </p>
        </div>

        <div class="card p-6 border-l-4 border-red-500 bg-red-50 dark:bg-red-900/10 text-left mb-8">
            <h4 class="font-bold text-red-800 dark:text-red-400 flex items-center gap-2 mb-2">
                <i class="fas fa-exclamation-triangle"></i> Emergency Access
            </h4>
            <p class="text-xs text-red-700 dark:text-red-300">
                The **Emergency & Crisis Panel** remains active during this time for critical reporting.
            </p>
            <div class="mt-4">
                <a href="{{ route('crisis.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-red-600 hover:underline">
                    Access Crisis Panel <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">
            Thank you for your patience
        </p>
    </div>
</body>
</html>
