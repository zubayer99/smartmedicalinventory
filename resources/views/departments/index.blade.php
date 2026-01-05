@extends('layouts.app')

@section('title', 'Departments - Smart Medical Inventory')
@section('page-title', 'Department Management')

@section('content')
<div x-data="{ 
    modalOpen: false, 
    isEdit: false, 
    formAction: '{{ route('departments.store') }}',
    dept: { id: '', name: '', code: '', head_of_department: '', contact_number: '', location: '', description: '', status: 'active' },
    openModal(mode, data = null) {
        this.isEdit = mode === 'edit';
        this.modalOpen = true;
        if (mode === 'edit' && data) {
            this.dept = { ...data };
            this.formAction = '/departments/' + data.id;
        } else {
            this.formAction = '{{ route('departments.store') }}';
            this.dept = { id: '', name: '', code: '', head_of_department: '', contact_number: '', location: '', description: '', status: 'active' };
        }
    }
}">

    <!-- Actions Bar -->
    <div class="card p-6 mb-6 flex flex-col md:flex-row justify-between gap-4">
        <form method="GET" action="{{ route('departments.index') }}" class="flex-1 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search departments..." class="form-control">
            <button type="submit" class="btn-primary"><i class="fas fa-search"></i></button>
        </form>
        <button @click="openModal('add')" class="btn-primary">
            <i class="fas fa-plus mr-2"></i> Add Department
        </button>
    </div>

    <!-- Departments Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Code</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Head of Dept</th>
                        <th class="px-6 py-3">Location</th>
                        <th class="px-6 py-3">Contact</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($departments as $dept)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800">
                            <td class="px-6 py-4 font-mono font-bold">{{ $dept->code }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">{{ $dept->name }}</td>
                            <td class="px-6 py-4">{{ $dept->head_of_department ?: '-' }}</td>
                            <td class="px-6 py-4">{{ $dept->location ?: '-' }}</td>
                            <td class="px-6 py-4">{{ $dept->contact_number ?: '-' }}</td>
                            <td class="px-6 py-4">
                                @if($dept->status === 'active')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end gap-2">
                                <button @click="openModal('edit', {{ $dept }})" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></button>
                                <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" onsubmit="return confirm('Delete this department?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">No departments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $departments->links() }}
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" @click="modalOpen = false"></div>
            
            <div class="relative bg-white dark:bg-slate-800 rounded-lg max-w-lg w-full p-6 shadow-xl transform transition-all">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4" x-text="isEdit ? 'Edit Department' : 'Add New Department'"></h3>
                
                <form :action="formAction" method="POST">
                    @csrf
                    <template x-if="isEdit">
                        @method('PUT')
                    </template>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Department Name</label>
                            <input type="text" name="name" x-model="dept.name" required class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Code</label>
                            <input type="text" name="code" x-model="dept.code" required class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Status</label>
                            <select name="status" x-model="dept.status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Head of Department</label>
                            <input type="text" name="head_of_department" x-model="dept.head_of_department" class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Contact Number</label>
                            <input type="text" name="contact_number" x-model="dept.contact_number" class="form-control">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Location</label>
                            <input type="text" name="location" x-model="dept.location" class="form-control">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium mb-1">Description</label>
                            <textarea name="description" x-model="dept.description" rows="2" class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="modalOpen = false" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Save Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
