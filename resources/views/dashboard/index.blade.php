@extends('layouts.blog')

@section('title', 'لوحة التحكم | مدونتي')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold">لوحة التحكم</h1>
            <p class="text-secondary mb-0">مرحبًا {{ auth()->user()->name }}</p>
        </div>
        <a class="btn btn-blog" href="{{ route('post.create') }}">إنشاء مقال</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="blog-card p-3 h-100"><p class="text-secondary mb-1">المقالات</p><strong class="h3">{{ $stats['posts'] }}</strong></div></div>
        <div class="col-6 col-lg-3"><div class="blog-card p-3 h-100"><p class="text-secondary mb-1">التصنيفات</p><strong class="h3">{{ $stats['categories'] }}</strong></div></div>
        <div class="col-6 col-lg-3"><div class="blog-card p-3 h-100"><p class="text-secondary mb-1">التعليقات</p><strong class="h3">{{ $stats['comments'] }}</strong></div></div>
        <div class="col-6 col-lg-3"><div class="blog-card p-3 h-100"><p class="text-secondary mb-1">المقالات المميزة</p><strong class="h3">{{ $stats['featured'] }}</strong></div></div>
    </div>

    <div class="row g-4">
        <section class="col-lg-7">
            <div class="blog-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">مقالاتي الأخيرة</h2>
                    <a href="{{ route('categories.index') }}">إدارة التصنيفات</a>
                </div>
                @forelse ($myPosts as $post)
                    <article class="d-flex justify-content-between align-items-center border-bottom py-3 gap-2">
                        <div>
                            <a class="fw-bold" href="{{ route('post.show', $post) }}">{{ $post->title }}</a>
                            <div class="small text-secondary">{{ $post->category->name }}</div>
                        </div>
                        <div class="d-flex gap-2">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('post.edit', $post) }}">تعديل</a>
                            <form method="POST" action="{{ route('post.destroy', $post) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">حذف</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="text-secondary mb-0">لم تنشر أي مقال بعد.</p>
                @endforelse
            </div>
        </section>

        <section class="col-lg-5">
            <div class="blog-card p-4">
                <h2 class="h5 fw-bold mb-3">أحدث التعليقات</h2>
                @forelse ($latestComments as $comment)
                    <article class="border-bottom py-2">
                        <strong>{{ $comment->author_name }}</strong>
                        <p class="mb-1">{{ \Illuminate\Support\Str::limit($comment->content, 90) }}</p>
                        <small class="text-secondary">
                            {{ $comment->post?->title ?? 'مقال محذوف' }}
                        </small>
                    </article>
                @empty
                    <p class="text-secondary mb-0">لا توجد تعليقات بعد.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
