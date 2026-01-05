@extends('layouts.app')

@section('title', (isset($page) ? 'Edit Page' : 'Create Page') . ' - Smart Medical Inventory')
@section('page-title', isset($page) ? 'Edit CMS Page' : 'Create CMS Page')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card p-6">
        <form action="{{ isset($page) ? route('cms.update', $page->id) : route('cms.store') }}" method="POST">
            @csrf
            @if(isset($page))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Page Title</label>
                        <input type="text" name="title" value="{{ old('title', $page->title ?? '') }}" required class="form-control" placeholder="Enter page title">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Content (HTML allowed)</label>
                        <textarea name="content" rows="15" required class="form-control font-mono text-sm" placeholder="Enter page content...">{{ old('content', $page->content ?? '') }}</textarea>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                        <h4 class="font-bold mb-4 text-slate-800 dark:text-white border-b pb-2">Settings</h4>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Slug (URL)</label>
                            <input type="text" name="slug" value="{{ old('slug', $page->slug ?? '') }}" class="form-control text-xs font-mono" placeholder="auto-generated-if-empty">
                        </div>

                        <div class="mb-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $page->is_published ?? false) ? 'checked' : '' }} class="rounded border-slate-300">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Publish immediately</span>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                        <h4 class="font-bold mb-4 text-slate-800 dark:text-white border-b pb-2">SEO Meta Tags</h4>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Meta Title</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title ?? '') }}" class="form-control" placeholder="Meta title">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Meta Description</label>
                            <textarea name="meta_description" rows="3" class="form-control text-xs" placeholder="Meta description">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t pt-6">
                <a href="{{ route('cms.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save mr-2"></i> Save Page
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
