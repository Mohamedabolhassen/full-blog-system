@extends('layouts.blog')

@section('title', $category->name.' | مدونتي')

@section('content')
    <section class="blog-card p-4 mb-4">
        <h1 class="h3 fw-bold">{{ $category->name }}</h1>
        <p class="text-secondary">{{ $category->topic }}</p>
        <p class="mb-0">{{ $category->bio }}</p>
    </section>

    <h2 class="h4 fw-bold mb-3">مقالات التصنيف</h2>
    @forelse ($posts as $post)
        <article class="blog-card p-3 mb-3">
            <h3 class="h5"><a href="{{ route('post.show', $post) }}">{{ $post->title }}</a></h3>
            <p class="text-secondary mb-0">
                بقلم <a href="{{ route('authors.show', $post->user) }}">{{ $post->user->name }}</a>
            </p>
        </article>
    @empty
        <p class="blog-card p-4">لا توجد مقالات في هذا التصنيف بعد.</p>
    @endforelse

    {{ $posts->links('pagination::bootstrap-5') }}
@endsection
