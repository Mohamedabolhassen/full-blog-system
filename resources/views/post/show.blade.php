@extends('layouts.blog')

@section('title', $post->title)

@section('content')
    <article class="blog-card p-4 mb-4">
        @if ($post->is_featured)
            <span class="badge text-bg-success mb-2">مقال مميز</span>
        @endif
        <h1 class="h3 fw-bold">{{ $post->title }}</h1>
        <p class="text-secondary">
            بقلم:
            <a href="{{ route('authors.show', $post->user) }}">{{ $post->user->name }}</a>
            · <a href="{{ route('categories.show', $post->category) }}">{{ $post->category->name }}</a>
        </p>

        @if ($post->image)
            <img class="img-fluid rounded my-3" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
        @endif

        <div class="lh-lg">{{ $post->content }}</div>

        <div class="d-flex align-items-center gap-2 mt-4">
            <span class="text-secondary">{{ $post->likes_count }} إعجاب</span>
            @auth
                @if ($post->is_liked)
                    <form method="POST" action="{{ route('post.likes.destroy', $post) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-secondary" type="submit">إلغاء الإعجاب</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('post.likes.store', $post) }}">
                        @csrf
                        <button class="btn btn-blog" type="submit">أعجبني</button>
                    </form>
                @endif
            @endauth
        </div>

        @auth
            @if (auth()->user()->is($post->user))
                <div class="d-flex gap-2 mt-3">
                    <a class="btn btn-outline-primary" href="{{ route('post.edit', $post) }}">تعديل المقال</a>
                    <form method="POST" action="{{ route('post.destroy', $post) }}" onsubmit="return confirm('هل تريد نقل المقال إلى المحذوفات؟')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit">حذف المقال</button>
                    </form>
                </div>
            @endif
        @endauth
    </article>

    <section class="blog-card p-4 mb-4" aria-labelledby="comments-heading">
        <h2 id="comments-heading" class="h4 fw-bold mb-3">التعليقات</h2>

        @forelse ($comments as $comment)
            <article class="border-bottom py-3">
                <h3 class="h6 fw-bold mb-1">{{ $comment->author_name }}</h3>
                <p class="mb-1">{{ $comment->content }}</p>
                <small class="text-secondary">{{ $comment->created_at->format('Y-m-d H:i') }}</small>
            </article>
        @empty
            <p class="text-secondary">لا توجد تعليقات حتى الآن.</p>
        @endforelse

        <div class="mt-3">
            {{ $comments->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <section class="blog-card p-4" aria-labelledby="add-comment-heading">
        <h2 id="add-comment-heading" class="h4 fw-bold mb-3">أضف تعليقك</h2>

        <form method="POST" action="{{ route('comments.store', $post) }}">
            @csrf

            <div class="mb-3">
                <label for="author_name" class="form-label">الاسم</label>
                <input
                    id="author_name"
                    name="author_name"
                    type="text"
                    value="{{ old('author_name') }}"
                    class="form-control @error('author_name') is-invalid @enderror"
                    maxlength="255"
                    required
                >
                @error('author_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">التعليق</label>
                <textarea
                    id="content"
                    name="content"
                    rows="4"
                    class="form-control @error('content') is-invalid @enderror"
                    required
                >{{ old('content') }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-blog">إضافة التعليق</button>
        </form>
    </section>
@endsection
