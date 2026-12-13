<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $post->comments()->create([
            'author_name' => $data['author_name'],
            'content' => $data['content'],
            // body عمود قديم مطلوب، فنحتفظ بنسخة منه للتوافق.
            'body' => $data['content'],
        ]);

        return redirect()
            ->route('post.show', $post)
            ->with('success', 'تم إضافة التعليق.');
    }
}
