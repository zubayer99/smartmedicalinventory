@extends('layouts.app')

@section('title', 'User Management - Smart Medical Inventory')
@section('page-title', 'User Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-users text-indigo-600"></i> User Management
            </h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Manage system users, roles, and permissions</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn-primary">
            <i class="fas fa-plus mr-2"></i> Add New User
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Contact</th>
                        <th class="px-6 py-3">Department</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($users as $user)
                    <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-primary-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-medium text-slate-900 dark:text-white">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->role === 'superadmin')
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold leading-5 text-purple-800 bg-purple-100 rounded-full dark:bg-purple-900/30 dark:text-purple-300">Super Admin</span>
                            @elseif($user->role === 'admin')
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900/30 dark:text-blue-300">Admin</span>
                            @elseif($user->role === 'supplier')
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold leading-5 text-orange-800 bg-orange-100 rounded-full dark:bg-orange-900/30 dark:text-orange-300">Supplier</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold leading-5 text-slate-800 bg-slate-100 rounded-full dark:bg-slate-700 dark:text-slate-300">Staff</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $user->phone ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($user->hospital_name)
                                <div class="font-medium text-slate-900 dark:text-white">{{ $user->hospital_name }}</div>
                                <div class="text-xs text-slate-500">{{ $user->department }}</div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('users.edit', $user->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-6 border-t border-slate-100 dark:border-slate-700">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
