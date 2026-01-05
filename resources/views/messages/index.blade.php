@extends('layouts.app')

@section('title', 'Messages - Smart Medical Inventory')
@section('page-title', 'Internal Mailbox')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Conversations List -->
    <div class="card p-6">
        <h3 class="font-bold text-slate-800 dark:text-white mb-4">Conversations</h3>
        <div class="space-y-2">
            @forelse($contacts as $contact)
                <a href="{{ route('messages.show', $contact->id) }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors border {{ request()->route('id') == $contact->id ? 'bg-blue-50 border-blue-200 dark:bg-blue-900/10 dark:border-blue-800' : 'border-transparent' }}">
                    <div class="h-10 w-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600">
                        {{ substr($contact->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-slate-900 dark:text-white truncate">{{ $contact->name }}</div>
                        <div class="text-xs text-slate-500 truncate">{{ $contact->role }}</div>
                    </div>
                </a>
            @empty
                <p class="text-sm text-slate-400 text-center py-4">No active conversations.</p>
            @endforelse
        </div>
    </div>

    <!-- Suggested Users / New Message -->
    <div class="md:col-span-2">
        <div class="card p-6 h-full flex flex-col items-center justify-center text-center">
            <div class="h-20 w-20 rounded-full bg-slate-100 flex items-center justify-center text-slate-300 text-4xl mb-4">
                <i class="fas fa-paper-plane"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">Select a contact to start messaging</h3>
            <p class="text-slate-500 mb-6">Communicate internally with other staff members.</p>
            
            <div class="w-full max-w-sm">
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">All Users</h4>
                <div class="grid grid-cols-1 gap-2 max-h-60 overflow-y-auto pr-2">
                    @foreach($allUsers as $user)
                        <a href="{{ route('messages.show', $user->id) }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $user->name }}</span>
                            <span class="ml-auto text-[10px] bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded text-slate-500">{{ $user->role }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
