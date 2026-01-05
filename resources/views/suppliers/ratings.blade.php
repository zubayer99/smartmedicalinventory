@extends('layouts.app')

@section('title', 'Rating for ' . $supplier->name . ' - Smart Medical Inventory')
@section('page-title', 'Supplier Feedback')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Supplier Profile & Info -->
    <div class="card p-6">
        <div class="text-center mb-6">
            <div class="h-24 w-24 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-4xl font-bold mx-auto mb-4">
                {{ substr($supplier->name, 0, 1) }}
            </div>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $supplier->name }}</h3>
            <p class="text-slate-500">{{ $supplier->hospital_name ?: 'Verified Supplier' }}</p>
        </div>

        <div class="space-y-4 text-sm">
            <div class="flex justify-between items-center py-2 border-b dark:border-slate-700">
                <span class="text-slate-500">Average Rating</span>
                <span class="font-bold text-yellow-500">
                    {{ number_format($supplier->averageRating(), 1) }} / 5.0
                </span>
            </div>
            <div class="flex justify-between items-center py-2 border-b dark:border-slate-700">
                <span class="text-slate-500">Total Reviews</span>
                <span class="font-bold">{{ $supplier->ratings->count() }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b dark:border-slate-700">
                <span class="text-slate-500">Member Since</span>
                <span class="font-bold">{{ $supplier->created_at->format('M Y') }}</span>
            </div>
        </div>

        <a href="{{ route('suppliers.index') }}" class="btn-secondary w-full mt-8">
            <i class="fas fa-arrow-left mr-2"></i> Back to List
        </a>
    </div>

    <!-- Rating Form & History -->
    <div class="md:col-span-2 space-y-6">
        <!-- Feedback Form -->
        <div class="card p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-4">Leave Your Feedback</h3>
            <form action="{{ route('suppliers.rate', $supplier->id) }}" method="POST">
                @csrf
                <div class="mb-4" x-data="{ rating: {{ $supplier->ratings()->where('rater_id', auth()->id())->first()->rating ?? 0 }} }">
                    <label class="block text-sm font-medium mb-2">Your Rating</label>
                    <div class="flex gap-2 text-2xl text-slate-300">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star cursor-pointer transition-colors" 
                               :class="rating >= {{ $i }} ? 'text-yellow-400' : 'hover:text-yellow-200'"
                               @click="rating = {{ $i }}"></i>
                        @endfor
                        <input type="hidden" name="rating" x-model="rating" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Review / Comments</label>
                    <textarea name="feedback" rows="4" class="form-control" placeholder="Share your experience with this supplier...">{{ $supplier->ratings()->where('rater_id', auth()->id())->first()->feedback ?? '' }}</textarea>
                </div>

                <button type="submit" class="btn-primary">
                    {{ $supplier->ratings()->where('rater_id', auth()->id())->count() > 0 ? 'Update Review' : 'Submit Review' }}
                </button>
            </form>
        </div>

        <!-- Rating History -->
        <div class="card p-6">
            <h3 class="font-bold text-slate-800 dark:text-white mb-6">Review History</h3>
            <div class="space-y-6">
                @forelse($ratings as $review)
                    <div class="flex gap-4 pb-6 border-b last:border-0 dark:border-slate-700">
                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-500 shrink-0">
                            {{ substr($review->rater->name, 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-1">
                                <div>
                                    <h4 class="font-bold text-sm text-slate-900 dark:text-white">{{ $review->rater->name }}</h4>
                                    <div class="flex text-yellow-400 text-xs gap-0.5 mt-0.5">
                                        @for($i=1; $i<=5; $i++)
                                            <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star"></i>
                                        @endfor
                                    </div>
                                </div>
                                <span class="text-[10px] text-slate-400 uppercase tracking-tighter font-bold">
                                    {{ $review->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed italic">
                                "{{ $review->feedback ?: 'No written feedback provided.' }}"
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-400 py-8 italic">No reviews yet for this supplier.</p>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $ratings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
