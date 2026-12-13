<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('posts')->orderBy('name')->paginate(12);

        return view('category.index', compact('categories'));
    }

    public function create(): View
    {
        return view('category.create', ['category' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $category = Category::create($this->validateCategory($request));

        return redirect()->route('categories.show', $category)->with('success', 'تم إنشاء القسم.');
    }

    public function show(Category $category): View
    {
        $posts = $category->posts()
            ->with('user')
            ->orderByDesc('published_at')
            ->paginate(6);

        return view('category.show', compact('category', 'posts'));
    }

    public function edit(Category $category): View
    {
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validateCategory($request));

        return redirect()->route('categories.show', $category)->with('success', 'تم تحديث القسم.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->posts()->withTrashed()->exists()) {
            return back()->withErrors([
                'category' => 'لا يمكن حذف قسم يحتوي على مقالات.',
            ]);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'تم حذف القسم.');
    }

    private function validateCategory(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'bio' => ['required', 'string'],
        ]);
    }
}
