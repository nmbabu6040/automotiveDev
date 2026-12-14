<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('blogs')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(15);

        return view('admin.blog-categories.index', compact('categories'));
    }

    public function create()
    {
        $category = new BlogCategory();

        return view('admin.blog-categories.create', compact('category'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_categories,slug',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $slug = Str::slug($validated['slug'] ?: $validated['name']);

        $baseSlug = $slug;
        $counter = 1;

        while (BlogCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        BlogCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('blog-categories.index')
            ->with('success', 'Blog category created successfully.');
    }

    public function edit(BlogCategory $blogCategory)
    {
        $category = $blogCategory;

        return view('admin.blog-categories.edit', compact('category'));
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blog_categories', 'slug')->ignore($blogCategory->id),
            ],
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $slug = Str::slug($validated['slug'] ?: $validated['name']);

        $baseSlug = $slug;
        $counter = 1;

        while (
            BlogCategory::where('slug', $slug)
            ->where('id', '!=', $blogCategory->id)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $blogCategory->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('blog-categories.index')
            ->with('success', 'Blog category updated successfully.');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        // Category delete হলেও সংশ্লিষ্ট Blog delete হবে না।
        $blogCategory->delete();

        return redirect()->route('blog-categories.index')
            ->with('success', 'Blog category deleted successfully.');
    }
}
