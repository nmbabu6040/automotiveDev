<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogTag;
use App\Models\BlogCategory;
use App\Models\BlogWhyChoose;
use App\Models\Testimonial;

class BlogController extends Controller
{
    public function show($slug)
    {
        $publishedBlogs = function ($query) {
            $query->where('status', true)
                ->where(function ($q) {
                    $q->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                });
        };

        // Blog Details
        $blog = Blog::where('slug', $slug)
            ->where('status', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->with([
                'blogCategory',
                'blogTags',
                'approvedComments' => function ($query) {
                    $query->latest();
                }
            ])
            ->withCount('approvedComments')
            ->firstOrFail();

        // Recent Published Posts
        $recentPosts = Blog::where('status', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->where('id', '!=', $blog->id)
            ->with('blogCategory')
            ->latest('published_at')
            ->latest('id')
            ->take(5)
            ->get();

        // Active Blog Categories
        $categories = BlogCategory::where('status', true)
            ->withCount([
                'blogs' => $publishedBlogs
            ])
            ->having('blogs_count', '>', 0)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Active Blog Tags
        $tags = BlogTag::where('status', true)
            ->withCount([
                'blogs' => $publishedBlogs
            ])
            ->having('blogs_count', '>', 0)
            ->orderBy('name')
            ->get();

        // Monthly Archives
        $archives = Blog::where('status', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->selectRaw('YEAR(published_at) as year, MONTH(published_at) as month, COUNT(*) as total')
            ->groupBy('year', 'month')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->take(10)
            ->get();

        $whyChooses = BlogWhyChoose::where('status', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        $testimonials = Testimonial::where('status', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();

        return view('frontend.blog.details', compact(
            'blog',
            'recentPosts',
            'categories',
            'archives',
            'tags',
            'whyChooses',
            'testimonials',
        ));
    }
}
