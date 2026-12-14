<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogTagController extends Controller
{
    public function index()
    {
        $tags = BlogTag::withCount('blogs')
            ->latest()
            ->paginate(20);

        return view('admin.blog-tags.index', compact('tags'));
    }

    public function create()
    {
        $tag = new BlogTag();

        return view('admin.blog-tags.create', compact('tag'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_tags,slug',
        ]);

        $slug = Str::slug($validated['slug'] ?: $validated['name']);

        $baseSlug = $slug;
        $counter = 1;

        while (BlogTag::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        BlogTag::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('blog-tags.index')
            ->with('success', 'Blog tag created successfully.');
    }

    public function edit(BlogTag $blogTag)
    {
        $tag = $blogTag;

        return view('admin.blog-tags.edit', compact('tag'));
    }

    public function update(Request $request, BlogTag $blogTag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blog_tags', 'slug')->ignore($blogTag->id),
            ],
        ]);

        $slug = Str::slug($validated['slug'] ?: $validated['name']);

        $baseSlug = $slug;
        $counter = 1;

        while (
            BlogTag::where('slug', $slug)
            ->where('id', '!=', $blogTag->id)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $blogTag->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('blog-tags.index')
            ->with('success', 'Blog tag updated successfully.');
    }

    public function destroy(BlogTag $blogTag)
    {
        // Tag delete হলে Blog delete হবে না।
        $blogTag->delete();

        return redirect()->route('blog-tags.index')
            ->with('success', 'Blog tag deleted successfully.');
    }
}
