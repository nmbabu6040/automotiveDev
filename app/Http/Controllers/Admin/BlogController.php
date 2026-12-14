<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with([
            'blogCategory',
            'blogTags'
        ])
            ->withCount('approvedComments')
            ->latest()
            ->paginate(15);

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $blog = new Blog();

        $categories = BlogCategory::where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $tags = BlogTag::where('status', true)
            ->orderBy('name')
            ->get();

        return view('admin.blogs.create', compact(
            'blog',
            'categories',
            'tags'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'subtitle' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'content' => 'required|string',

            'blog_category_id' => [
                'required',
                Rule::exists('blog_categories', 'id')
                    ->where('status', true),
            ],

            'tags' => 'nullable|array',

            'tags.*' => [
                'integer',
                'distinct',
                Rule::exists('blog_tags', 'id')
                    ->where('status', true),
            ],

            'sort_order' => 'nullable|integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        $tagIds = $validated['tags'] ?? [];

        unset($validated['tags']);

        // Generate unique slug
        $slug = Str::slug($validated['slug'] ?: $validated['title']);

        $baseSlug = $slug ?: 'blog';
        $slug = $baseSlug;
        $counter = 1;

        while (Blog::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('blogs', 'public');
        }

        DB::transaction(function () use ($validated, $tagIds) {
            $blog = Blog::create($validated);

            $blog->blogTags()->sync($tagIds);
        });

        return redirect()->route('blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    public function edit(Blog $blog)
    {
        $categories = BlogCategory::where('status', true)
            ->orWhere('id', $blog->blog_category_id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $tags = BlogTag::where('status', true)
            ->orWhereHas('blogs', function ($query) use ($blog) {
                $query->where('blogs.id', $blog->id);
            })
            ->orderBy('name')
            ->get();

        $selectedTags = $blog->blogTags()
            ->pluck('blog_tags.id')
            ->toArray();

        return view('admin.blogs.edit', compact(
            'blog',
            'categories',
            'tags',
            'selectedTags'
        ));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($blog->id),
            ],

            'subtitle' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'content' => 'required|string',

            'blog_category_id' => [
                'required',
                Rule::exists('blog_categories', 'id')
                    ->where('status', true),
            ],

            'tags' => 'nullable|array',

            'tags.*' => [
                'integer',
                'distinct',
                Rule::exists('blog_tags', 'id')
                    ->where('status', true),
            ],

            'sort_order' => 'nullable|integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        $tagIds = $validated['tags'] ?? [];

        unset($validated['tags']);

        // Generate unique slug
        $slug = Str::slug($validated['slug'] ?: $validated['title']);

        $baseSlug = $slug ?: 'blog';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
            ->where('id', '!=', $blog->id)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $oldImage = $blog->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('blogs', 'public');

            $validated['image'] = $newImage;
        }

        try {
            DB::transaction(function () use ($blog, $validated, $tagIds) {
                $blog->update($validated);

                $blog->blogTags()->sync($tagIds);
            });
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        // Delete old image after successful update
        if (
            $newImage &&
            $oldImage &&
            Storage::disk('public')->exists($oldImage)
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $image = $blog->image;

        DB::transaction(function () use ($blog) {
            $blog->blogTags()->detach();

            $blog->delete();
        });

        if ($image && Storage::disk('public')->exists($image)) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }
}
