<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;

class AuthorController extends Controller
{
    public function show(User $user): View
    {
        $user->loadCount('posts');
        $posts = $user->posts()
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate(6);

        return view('authors.show', compact('user', 'posts'));
    }
}
