@extends('layouts.app')

@section('title', 'Chat with ' . $contact->name . ' - Smart Medical Inventory')
@section('page-title', 'Messaging')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 h-[calc(100vh-12rem)]">
    <!-- Sidebar -->
    <div class="card p-4 hidden md:block">
        <a href="{{ route('messages.index') }}" class="flex items-center gap-2 text-sm font-medium text-blue-600 mb-4 hover:underline">
            <i class="fas fa-arrow-left"></i> All Conversations
        </a>
        <h3 class="font-bold text-slate-800 dark:text-white mb-4">Contact</h3>
        <div class="text-center pb-6 border-b dark:border-slate-700 mb-6">
            <div class="h-20 w-20 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-3xl font-bold mx-auto mb-3">
                {{ substr($contact->name, 0, 1) }}
            </div>
            <h4 class="font-bold text-slate-900 dark:text-white">{{ $contact->name }}</h4>
            <p class="text-xs text-slate-500">{{ $contact->role }}</p>
        </div>
        <div class="space-y-2 text-sm text-slate-500">
            <div class="flex items-center gap-2"><i class="fas fa-envelope w-4"></i> {{ $contact->email }}</div>
            <div class="flex items-center gap-2"><i class="fas fa-hospital w-4"></i> {{ $contact->hospital_name ?: 'N/A' }}</div>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="md:col-span-3 card flex flex-col p-0 overflow-hidden" 
         x-data="{ 
            messages: @js($messages),
            newMessage: '',
            userId: @js(auth()->id()),
            scrollDown() {
                this.$nextTick(() => { $refs.scrollContainer.scrollTop = $refs.scrollContainer.scrollHeight; });
            },
            async fetchNew() {
                try {
                    const res = await fetch('{{ route('messages.poll', $contact->id) }}');
                    const data = await res.json();
                    if (data.length > 0) {
                        this.messages = [...this.messages, ...data];
                        this.scrollDown();
                    }
                } catch(e) {}
            }
         }"
         x-init="scrollDown(); setInterval(() => fetchNew(), 5000)">
        
        <!-- Chat Header -->
        <div class="p-4 border-b dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-slate-200 md:hidden flex items-center justify-center font-bold">
                    {{ substr($contact->name, 0, 1) }}
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 dark:text-white leading-tight">{{ $contact->name }}</h4>
                    <span class="text-[10px] text-green-500 flex items-center gap-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Online
                    </span>
                </div>
            </div>
        </div>

        <!-- Messages List -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4" x-ref="scrollContainer">
            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.sender_id == userId ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.sender_id == userId ? 'bg-blue-600 text-white rounded-l-lg rounded-tr-lg' : 'bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200 rounded-r-lg rounded-tl-lg'" 
                         class="max-w-[80%] p-3 shadow-sm">
                        <p class="text-sm" x-text="msg.body"></p>
                        <div :class="msg.sender_id == userId ? 'text-blue-200' : 'text-slate-400'" 
                             class="text-[10px] mt-1 text-right">
                            <span x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Message Input -->
        <div class="p-4 border-t dark:border-slate-700 bg-white dark:bg-slate-800">
            <form action="{{ route('messages.store') }}" method="POST" class="flex gap-2" @submit="newMessage = ''">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $contact->id }}">
                <input type="text" name="body" x-model="newMessage" required
                       placeholder="Type your message..." 
                       class="form-control flex-1 focus:ring-blue-500">
                <button type="submit" class="p-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
