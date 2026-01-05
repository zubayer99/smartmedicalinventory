<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsPageController extends Controller
{
    public function index()
    {
        $pages = CmsPage::latest()->paginate(10);
        return view('cms.index', compact('pages'));
    }

    public function create()
    {
        return view('cms.editor');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:cms_pages,slug|max:255',
            'content' => 'required|string',
            'is_published' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        CmsPage::create($validated);

        return redirect()->route('cms.index')->with('success', 'Page created successfully.');
    }

    public function edit(CmsPage $page)
    {
        return view('cms.editor', compact('page'));
    }

    public function update(Request $request, CmsPage $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:cms_pages,slug,' . $page->id,
            'content' => 'required|string',
            'is_published' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $page->update($validated);

        return redirect()->route('cms.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(CmsPage $page)
    {
        $page->delete();
        return back()->with('success', 'Page deleted successfully.');
    }

    public function show($slug)
    {
        $page = CmsPage::where('slug', $slug)->published()->firstOrFail();
        return view('cms.show', compact('page'));
    }
}
