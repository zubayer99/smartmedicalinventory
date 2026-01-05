@extends('layouts.app')

@section('title', 'CMS Management - Smart Medical Inventory')
@section('page-title', 'CMS Pages')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-slate-800 dark:text-white">Manage Pages</h2>
    <a href="{{ route('cms.create') }}" class="btn-primary">
        <i class="fas fa-plus mr-2"></i> Create New Page
    </a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-500 dark:text-slate-400">
            <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-700 dark:text-slate-300">
                <tr>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Slug</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Last Updated</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($pages as $page)
                    <tr class="bg-white hover:bg-slate-50 dark:bg-slate-800">
                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">{{ $page->title }}</td>
                        <td class="px-6 py-4 font-mono text-xs">{{ $page->slug }}</td>
                        <td class="px-6 py-4">
                            @if($page->is_published)
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Published</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $page->updated_at->format('d M, Y') }}</td>
                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                            <a href="{{ route('cms.show_public', $page->slug) }}" target="_blank" class="text-slate-600 hover:text-slate-800" title="View Public Page">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('cms.edit', $page->id) }}" class="text-blue-600 hover:text-blue-800" title="Edit Page">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cms.destroy', $page->id) }}" method="POST" onsubmit="return confirm('Delete this page?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Delete Page">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">No CMS pages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $pages->links() }}
    </div>
</div>
@endsection
