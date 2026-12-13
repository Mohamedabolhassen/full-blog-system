@extends('layouts.blog')

@section('title', $user->name.' | الكتّاب')

@section('content')
    <section class="p-4 p-md-5 rounded-4 text-white mb-4" style="background: #121C26">
        <h1 class="h2 fw-bold">{{ $user->name }}</h1>
        <p class="mb-0">{{ $user->posts_count }} مقال</p>
    </section>

    <h2 class="h4 fw-bold mb-3">مقالات الكاتب</h2>
    @forelse ($posts as $post)
        <article class="blog-card p-4 mb-3">
            @if ($post->is_featured)
                <span class="badge text-bg-success mb-2">مميز</span>
            @endif
            <h3 class="h5"><a href="{{ route('post.show', $post) }}">{{ $post->title }}</a></h3>
            <p class="text-secondary mb-2">{{ $post->category->name }}</p>
            <p class="mb-0">{{ \Illuminate\Support\Str::limit($post->content, 180) }}</p>
        </article>
    @empty
        <p class="blog-card p-4">لا توجد مقالات لهذا الكاتب.</p>
    @endforelse

    {{ $posts->links('pagination::bootstrap-5') }}
@endsection
