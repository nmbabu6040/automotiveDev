<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;

class BlogCommentController extends Controller
{
    public function index()
    {
        $comments = BlogComment::with('blog')
            ->latest()
            ->paginate(20);

        return view('admin.blog-comments.index', compact('comments'));
    }

    public function updateStatus(BlogComment $comment)
    {
        $comment->update([
            'status' => !$comment->status,
        ]);

        return redirect()->route('blog-comments.index')
            ->with('success', 'Comment status updated successfully.');
    }

    public function destroy(BlogComment $comment)
    {
        $comment->delete();

        return redirect()->route('blog-comments.index')
            ->with('success', 'Comment deleted successfully.');
    }
}
