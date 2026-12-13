<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = isset($validated['search']) ? trim($validated['search']) : null;

        $categories = Category::withCount('posts')->orderBy('name')->get();
        $posts = Post::with(['user', 'category'])
            ->withCount('likes')
            ->search($search)
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString();
        $featuredPosts = Post::with('user')
            ->where('is_featured', true)
            ->latest('published_at')
            ->take(3)
            ->get();
        $recentPosts = Post::with('user')->latest('published_at')->take(4)->get();
        $popularPosts = Post::with('user')
            ->withCount('likes')
            ->orderByDesc('likes_count')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();
        $latestComments = Comment::with('post')->latest()->take(5)->get();

        return view('post.index', compact(
            'categories',
            'posts',
            'search',
            'featuredPosts',
            'recentPosts',
            'popularPosts',
            'latestComments',
        ));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('post.postcreate', ['categories' => $categories, 'post' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $post = $request->user()->posts()->create($data);

        return redirect()->route('post.show', $post)->with('success', 'تم نشر المقال.');
    }

    public function show(Post $post): View
    {
        $post->load(['user', 'category'])->loadCount('likes');
        $post->setAttribute(
            'is_liked',
            auth()->check() && $post->likes()->whereKey(auth()->id())->exists(),
        );

        $comments = $post->comments()
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        return view('post.show', compact('post', 'comments'));
    }

    public function edit(Request $request, Post $post): View
    {
        $this->ensureOwner($request, $post);

        $categories = Category::orderBy('name')->get();

        return view('post.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->ensureOwner($request, $post);
        $data = $this->validatePost($request, $post);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $post->update($data);

        return redirect()->route('post.show', $post)->with('success', 'تم تحديث المقال.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->ensureOwner($request, $post);
        $post->delete();

        return redirect()->route('home')->with('success', 'تم نقل المقال إلى المحذوفات.');
    }

    private function validatePost(Request $request, ?Post $post = null): array
    {
        $slugRule = Rule::unique('posts', 'slug');

        if ($post !== null) {
            $slugRule->ignore($post->id);
        }

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', $slugRule],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);
    }

    private function ensureOwner(Request $request, Post $post): void
    {
        abort_unless($post->user_id === $request->user()->id, 403);
    }
}
