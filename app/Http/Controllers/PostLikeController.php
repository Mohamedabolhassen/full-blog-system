<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostLikeController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        $post->likes()->syncWithoutDetaching([$request->user()->id]);

        return back()->with('success', 'تم تسجيل إعجابك.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $post->likes()->detach($request->user()->id);

        return back()->with('success', 'تم إلغاء الإعجاب.');
    }
}
