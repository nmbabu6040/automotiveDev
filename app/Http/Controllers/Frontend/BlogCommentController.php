<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
    public function store(Request $request, $slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'comment' => 'required|string|min:3|max:3000',
        ]);

        BlogComment::create([
            'blog_id' => $blog->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'website' => $validated['website'] ?? null,
            'comment' => $validated['comment'],
            'status' => false,
        ]);

        return redirect()
            ->route('blog.details', $blog->slug)
            ->with('comment_success', 'Your comment has been submitted and is awaiting approval.');
    }
}
