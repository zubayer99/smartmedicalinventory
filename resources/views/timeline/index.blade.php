@extends('layouts.app')

@section('title', 'Inventory Timeline - Smart Medical Inventory')
@section('page-title', 'Inventory Timeline')

@section('content')
<div class="card p-6">
    <div id="calendar"></div>
</div>

<!-- Event Details Modal -->
<div x-data="{ open: false, event: {} }" 
     @event-clicked.window="open = true; event = $event.detail"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" @click="open = false"></div>
        
        <div class="relative bg-white dark:bg-slate-800 rounded-lg max-w-md w-full p-6 shadow-xl transform transition-all">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2" x-text="event.title"></h3>
            <div class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                <p><strong>Date:</strong> <span x-text="new Date(event.start).toLocaleString()"></span></p>
                <p><strong>Type:</strong> <span x-text="event.extendedProps?.type"></span></p>
                <p><strong>User:</strong> <span x-text="event.extendedProps?.user"></span></p>
                <p x-show="event.extendedProps?.notes"><strong>Notes:</strong> <span x-text="event.extendedProps?.notes"></span></p>
            </div>
            <div class="mt-6 flex justify-end">
                <button @click="open = false" class="btn-primary">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            events: '{{ route("timeline.feed") }}',
            eventClick: function(info) {
                window.dispatchEvent(new CustomEvent('event-clicked', { detail: info.event }));
            },
            height: 'auto',
            themeSystem: 'standard'
        });
        calendar.render();
    });
</script>
@endpush
@endsection
