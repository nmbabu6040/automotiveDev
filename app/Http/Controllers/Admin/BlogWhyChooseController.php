<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogWhyChoose;
use Illuminate\Http\Request;

class BlogWhyChooseController extends Controller
{
    public function index()
    {
        $items = BlogWhyChoose::orderBy('sort_order')
            ->latest('id')
            ->paginate(15);

        return view('admin.blog-why-chooses.index', compact('items'));
    }

    public function create()
    {
        return view('admin.blog-why-chooses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        BlogWhyChoose::create($validated);

        return redirect()->route('blog-why-chooses.index')
            ->with('success', 'Why Choose Us item created successfully.');
    }

    public function edit(BlogWhyChoose $blogWhyChoose)
    {
        return view('admin.blog-why-chooses.edit', compact('blogWhyChoose'));
    }

    public function update(Request $request, BlogWhyChoose $blogWhyChoose)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $blogWhyChoose->update($validated);

        return redirect()->route('blog-why-chooses.index')
            ->with('success', 'Why Choose Us item updated successfully.');
    }

    public function destroy(BlogWhyChoose $blogWhyChoose)
    {
        $blogWhyChoose->delete();

        return redirect()->route('blog-why-chooses.index')
            ->with('success', 'Why Choose Us item deleted successfully.');
    }
}
