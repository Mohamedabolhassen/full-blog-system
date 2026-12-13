<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'posts' => Post::count(),
            'categories' => Category::count(),
            'comments' => Comment::count(),
            'featured' => Post::where('is_featured', true)->count(),
        ];
        $myPosts = $request->user()
            ->posts()
            ->with('category')
            ->latest()
            ->take(6)
            ->get();
        $latestComments = Comment::with('post')->latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'myPosts', 'latestComments'));
    }
}
