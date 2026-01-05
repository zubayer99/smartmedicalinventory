@extends('layouts.app')

@section('title', 'Manage Donors - Smart Medical Inventory')
@section('page-title', 'Donor Management')

@section('content')
<div x-data="{ 
    modalOpen: false, 
    isEdit: false, 
    formAction: '{{ route('blood.donors.store') }}',
    donor: { id: '', name: '', age: '', gender: 'Male', blood_group: 'A+', contact: '', email: '', address: '', last_donation_date: '' },
    openModal(mode, data = null) {
        this.isEdit = mode === 'edit';
        this.modalOpen = true;
        if (mode === 'edit' && data) {
            this.donor = { ...data };
            this.formAction = '/blood/donors/' + data.id;
        } else {
            this.formAction = '{{ route('blood.donors.store') }}';
            this.donor = { id: '', name: '', age: '', gender: 'Male', blood_group: 'A+', contact: '', email: '', address: '', last_donation_date: '' };
        }
    }
}">

    <!-- Actions Bar -->
    <div class="card p-6 mb-6 flex flex-col md:flex-row justify-between gap-4">
        <form method="GET" action="{{ route('blood.donors') }}" class="flex-1 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search donors..." class="form-control">
            <select name="blood_group" class="form-control w-32">
                <option value="">All Groups</option>
                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                    <option value="{{ $bg }}" {{ request('blood_group') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary"><i class="fas fa-search"></i></button>
        </form>
        <button @click="openModal('add')" class="btn-primary">
            <i class="fas fa-plus mr-2"></i> Add Donor
        </button>
    </div>

    <!-- Donors Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Group</th>
                        <th class="px-6 py-3">Age/Gender</th>
                        <th class="px-6 py-3">Contact</th>
                        <th class="px-6 py-3">Last Donation</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($donors as $donor)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800">
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">{{ $donor->name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">{{ $donor->blood_group }}</span>
                            </td>
                            <td class="px-6 py-4">{{ $donor->age }} / {{ $donor->gender }}</td>
                            <td class="px-6 py-4">
                                <div class="text-slate-900 dark:text-white">{{ $donor->contact }}</div>
                                <div class="text-xs">{{ $donor->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $donor->last_donation_date ? $donor->last_donation_date->format('d M, Y') : 'Never' }}
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end gap-2">
                                <button @click="openModal('edit', {{ $donor }})" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></button>
                                <form action="{{ route('blood.donors.destroy', $donor->id) }}" method="POST" onsubmit="return confirm('Delete this donor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">No donors found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $donors->links() }}
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" @click="modalOpen = false"></div>
            
            <div class="relative bg-white dark:bg-slate-800 rounded-lg max-w-lg w-full p-6 shadow-xl transform transition-all">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4" x-text="isEdit ? 'Edit Donor' : 'Add New Donor'"></h3>
                
                <form :action="formAction" method="POST">
                    @csrf
                    <template x-if="isEdit">
                        @method('PUT')
                    </template>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Full Name</label>
                            <input type="text" name="name" x-model="donor.name" required class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Blood Group</label>
                            <select name="blood_group" x-model="donor.blood_group" class="form-control">
                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                    <option value="{{ $bg }}">{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Gender</label>
                            <select name="gender" x-model="donor.gender" class="form-control">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Age</label>
                            <input type="number" name="age" x-model="donor.age" required min="18" max="65" class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Contact</label>
                            <input type="text" name="contact" x-model="donor.contact" required class="form-control">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Email (Optional)</label>
                            <input type="email" name="email" x-model="donor.email" class="form-control">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Address</label>
                            <textarea name="address" x-model="donor.address" rows="2" class="form-control"></textarea>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Last Donation Date</label>
                            <input type="date" name="last_donation_date" x-model="donor.last_donation_date" class="form-control">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="modalOpen = false" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Save Donor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
