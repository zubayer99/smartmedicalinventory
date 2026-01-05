@extends('layouts.app')

@section('title', 'Blood Inventory - Smart Medical Inventory')
@section('page-title', 'Blood Bag Inventory')

@section('content')
<div x-data="{ 
    modalOpen: false, 
    bag: { donor_id: '', blood_group: 'A+', bag_number: '{{ strtoupper(uniqid('BB-')) }}', volume: 450, collection_date: '{{ date('Y-m-d') }}', expiry_date: '{{ date('Y-m-d', strtotime('+35 days')) }}', storage_location: '' },
    openModal() {
        this.bag.bag_number = 'BB-' + Math.random().toString(36).substr(2, 9).toUpperCase();
        this.modalOpen = true;
    }
}">

    <!-- Filters & Actions -->
    <div class="card p-6 mb-6 flex flex-col md:flex-row justify-between gap-4">
        <form method="GET" action="{{ route('blood.inventory') }}" class="flex-1 flex gap-2 flex-wrap">
            <select name="blood_group" class="form-control w-32">
                <option value="">All Groups</option>
                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                    <option value="{{ $bg }}" {{ request('blood_group') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control w-32">
                <option value="">All Status</option>
                <option value="Available" {{ request('status') === 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Reserved" {{ request('status') === 'Reserved' ? 'selected' : '' }}>Reserved</option>
                <option value="Used" {{ request('status') === 'Used' ? 'selected' : '' }}>Used</option>
                <option value="Expired" {{ request('status') === 'Expired' ? 'selected' : '' }}>Expired</option>
            </select>
            <button type="submit" class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('blood.inventory') }}" class="btn-secondary"><i class="fas fa-redo"></i></a>
        </form>
        <button @click="openModal()" class="btn-primary">
            <i class="fas fa-plus mr-2"></i> Add Blood Bag
        </button>
    </div>

    <!-- Inventory Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Bag Number</th>
                        <th class="px-6 py-3">Group</th>
                        <th class="px-6 py-3">Vol (ml)</th>
                        <th class="px-6 py-3">Donor</th>
                        <th class="px-6 py-3">Dates</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($bags as $bag)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800">
                            <td class="px-6 py-4 font-mono font-medium">{{ $bag->bag_number }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-white border shadow-sm">{{ $bag->blood_group }}</span>
                            </td>
                            <td class="px-6 py-4">{{ $bag->volume }}</td>
                            <td class="px-6 py-4">
                                {{ $bag->donor ? $bag->donor->name : 'Anonymous/External' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs">
                                    <span class="text-slate-400">Coll:</span> {{ $bag->collection_date->format('d M') }}<br>
                                    <span class="text-slate-400">Exp:</span> 
                                    <span class="{{ $bag->is_expired ? 'text-red-600 font-bold' : '' }}">{{ $bag->expiry_date->format('d M, Y') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($bag->status === 'Available')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Available</span>
                                @elseif($bag->status === 'Used')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Used</span>
                                @elseif($bag->status === 'Expired')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Expired</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">{{ $bag->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($bag->status === 'Available')
                                    <form action="{{ route('blood.inventory.status', $bag->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Used">
                                        <button type="submit" class="btn-secondary text-xs" title="Mark as Used">
                                            <i class="fas fa-check"></i> Used
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">No blood bags found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $bags->links() }}
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" @click="modalOpen = false"></div>
            
            <div class="relative bg-white dark:bg-slate-800 rounded-lg max-w-lg w-full p-6 shadow-xl transform transition-all">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Add Blood Bag</h3>
                
                <form action="{{ route('blood.inventory.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Donor (Optional)</label>
                            <select name="donor_id" x-model="bag.donor_id" class="form-control">
                                <option value="">Select Donor</option>
                                @foreach($donors as $donor)
                                    <option value="{{ $donor->id }}">{{ $donor->name }} ({{ $donor->blood_group }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Blood Group</label>
                            <select name="blood_group" x-model="bag.blood_group" class="form-control">
                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                    <option value="{{ $bg }}">{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Volume (ml)</label>
                            <input type="number" name="volume" x-model="bag.volume" required class="form-control">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Bag Number</label>
                            <input type="text" name="bag_number" x-model="bag.bag_number" required class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Collection Date</label>
                            <input type="date" name="collection_date" x-model="bag.collection_date" required class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Expiry Date</label>
                            <input type="date" name="expiry_date" x-model="bag.expiry_date" required class="form-control">
                        </div>
                         <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Storage Location</label>
                            <input type="text" name="storage_location" x-model="bag.storage_location" class="form-control" placeholder="e.g., Fridge A, Shelf 2">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="modalOpen = false" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Save to Inventory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
