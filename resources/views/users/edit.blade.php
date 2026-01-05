@extends('layouts.app')

@section('title', 'Edit User - Smart Medical Inventory')
@section('page-title', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="flex items-center text-slate-500 hover:text-slate-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
    </div>

    <div class="card">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700">
            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Edit User Account</h3>
            <p class="text-sm text-slate-500 mt-1">Update information for {{ $user->name }}</p>
        </div>

        <div class="p-6">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">New Password <span class="text-xs text-slate-400 font-normal">(Leave blank to keep current)</span></label>
                            <input type="password" id="password" name="password" class="form-control">
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Confirm New Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Role <span class="text-red-500">*</span></label>
                        <select id="role" name="role" class="form-control" required>
                            @if(auth()->user()->isSuperAdmin())
                                <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                            @endif
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="supplier" {{ old('role', $user->role) === 'supplier' ? 'selected' : '' }}>Supplier</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Phone Number</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>

                        <div>
                            <label for="hospital_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Hospital Name</label>
                            <input type="text" id="hospital_name" name="hospital_name" class="form-control" value="{{ old('hospital_name', $user->hospital_name) }}">
                        </div>
                    </div>

                    <div>
                        <label for="department" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Department</label>
                        <input type="text" id="department" name="department" class="form-control" value="{{ old('department', $user->department) }}">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-slate-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-slate-700 dark:text-slate-300">
                            Active Account
                        </label>
                    </div>

                    <div class="pt-4 flex gap-4">
                        <button type="submit" class="flex-1 btn-primary">
                            <i class="fas fa-save mr-2"></i> Update User
                        </button>
                        <a href="{{ route('users.index') }}" class="btn-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
