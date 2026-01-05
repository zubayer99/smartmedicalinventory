@extends('layouts.app')

@section('title', ($page->meta_title ?: $page->title) . ' - Smart Medical Inventory')

@section('page-title', $page->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card p-8 prose prose-slate dark:prose-invert max-w-none">
        {!! $page->content !!}
    </div>
</div>
@endsection
