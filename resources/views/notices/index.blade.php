@extends('layouts.app')

@section('title', 'Notice Board Management - Smart Medical Inventory')
@section('page-title', 'Notice Board & Task Reminders')

@section('content')
<div x-data="{ 
    modalOpen: false, 
    isEdit: false, 
    formAction: '{{ route('notices.store') }}',
    notice: { id: '', title: '', content: '', type: 'notice', priority: 'medium', target_role: 'all', due_date: '', is_active: 1 },
    openModal(mode, data = null) {
        this.isEdit = mode === 'edit';
        this.modalOpen = true;
        if (mode === 'edit' && data) {
            this.notice = { ...data };
            this.formAction = '/notices/' + data.id;
        } else {
            this.formAction = '{{ route('notices.store') }}';
            this.notice = { id: '', title: '', content: '', type: 'notice', priority: 'medium', target_role: 'all', due_date: '', is_active: 1 };
        }
    }
}">

    <!-- Actions Bar -->
    <div class="card p-6 mb-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Active Notices & Tasks</h3>
        <button @click="openModal('add')" class="btn-primary">
            <i class="fas fa-plus mr-2"></i> Create New
        </button>
    </div>

    <!-- Notices Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Target</th>
                        <th class="px-6 py-3">Priority</th>
                        <th class="px-6 py-3">Due Date</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($notices as $n)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800">
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $n->type === 'task' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $n->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900 dark:text-white">{{ $n->title }}</div>
                                <div class="text-xs text-slate-400 truncate max-w-xs">{{ Str::limit($n->content, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 capitalize">{{ $n->target_role }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $n->priority === 'high' ? 'bg-red-100 text-red-700' : ($n->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                    {{ $n->priority }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $n->due_date ? $n->due_date->format('d M, Y') : '-' }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('notices.toggle', $n->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $n->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $n->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end gap-2">
                                <button @click="openModal('edit', {{ json_encode($n) }})" class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('notices.destroy', $n->id) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $notices->links() }}
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" @click="modalOpen = false"></div>
            
            <div class="relative bg-white dark:bg-slate-800 rounded-lg max-w-lg w-full p-6 shadow-xl transform transition-all">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4" x-text="isEdit ? 'Edit Record' : 'Create New Notice/Task'"></h3>
                
                <form :action="formAction" method="POST">
                    @csrf
                    <template x-if="isEdit">
                        @method('PUT')
                    </template>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Title</label>
                            <input type="text" name="title" x-model="notice.title" required class="form-control" placeholder="Short description">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Content</label>
                            <textarea name="content" x-model="notice.content" rows="3" required class="form-control" placeholder="Detailed message/instructions"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Type</label>
                                <select name="type" x-model="notice.type" class="form-control">
                                    <option value="notice">Notice</option>
                                    <option value="task">Task</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Priority</label>
                                <select name="priority" x-model="notice.priority" class="form-control">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Target Role</label>
                                <select name="target_role" x-model="notice.target_role" class="form-control">
                                    <option value="all">All Roles</option>
                                    <option value="admin">Admins Only</option>
                                    <option value="staff">Staff Only</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Due Date (Optional)</label>
                                <input type="date" name="due_date" x-model="notice.due_date" class="form-control">
                            </div>
                        </div>

                        <div x-show="isEdit">
                             <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" x-model="notice.is_active" class="rounded border-slate-300 text-blue-600">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Is Active</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="modalOpen = false" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
