@extends('layouts.blog')

@section('title', 'الرئيسية | مدونتي')

@section('content')
    <section class="p-4 p-md-5 mb-4 rounded-4 text-white" style="background: #121C26">
        <h1 class="display-6 fw-bold">مرحبًا في مدونتي</h1>
        <p class="mb-4">مقالات وأفكار جديدة من كتّاب المدونة.</p>
        <form method="GET" action="{{ route('home') }}" class="row g-2">
            <div class="col-md-9">
                <label for="search" class="visually-hidden">ابحث في المقالات</label>
                <input id="search" name="search" value="{{ $search }}" class="form-control" placeholder="ابحث بعنوان المقال">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-blog" type="submit">بحث</button>
            </div>
        </form>
    </section>

    @if (!$search && $featuredPosts->isNotEmpty())
        <section class="mb-4">
            <h2 class="h4 fw-bold mb-3">مقالات مميزة</h2>
            <div class="row g-3">
                @foreach ($featuredPosts as $featuredPost)
                    <div class="col-md-4">
                        <article class="blog-card h-100 p-3">
                            <span class="badge text-bg-success mb-2">مميز</span>
                            <h3 class="h5">
                                <a class="text-dark text-decoration-none" href="{{ route('post.show', $featuredPost) }}">
                                    {{ $featuredPost->title }}
                                </a>
                            </h3>
                            <a class="small text-secondary" href="{{ route('authors.show', $featuredPost->user) }}">
                                بقلم {{ $featuredPost->user->name }}
                            </a>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <div class="row g-4">
        <main class="col-lg-8">
            <section class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 fw-bold mb-0">{{ $search ? 'نتائج البحث' : 'أحدث المقالات' }}</h2>
                    @auth
                        <a class="btn btn-sm btn-blog" href="{{ route('post.create') }}">مقال جديد</a>
                    @endauth
                </div>

                @forelse ($posts as $post)
                    <article class="blog-card overflow-hidden mb-3">
                        <div class="row g-0">
                            @if ($post->image)
                                <div class="col-md-4">
                                    <img class="w-100 h-100 object-fit-cover" style="min-height: 180px" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                                </div>
                            @endif
                            <div class="{{ $post->image ? 'col-md-8' : 'col-12' }} p-3">
                                @if ($post->is_featured)
                                    <span class="badge text-bg-success mb-2">مميز</span>
                                @endif
                                <a class="text-decoration-none text-dark" href="{{ route('post.show', $post) }}">
                                    <h3 class="h5 fw-bold">{{ $post->title }}</h3>
                                </a>
                                <p class="text-secondary mb-2">
                                    <a class="text-secondary" href="{{ route('authors.show', $post->user) }}">{{ $post->user->name }}</a>
                                    · <a class="text-secondary" href="{{ route('categories.show', $post->category) }}">{{ $post->category->name }}</a>
                                </p>
                                <p>{{ \Illuminate\Support\Str::limit($post->content, 150) }}</p>
                                <a href="{{ route('post.show', $post) }}" class="btn btn-blog btn-sm">اقرأ المقال</a>
                                <span class="small text-secondary me-2">إعجابات: {{ $post->likes_count }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="blog-card p-4">لا توجد مقالات تطابق البحث.</p>
                @endforelse

                {{ $posts->links('pagination::bootstrap-5') }}
            </section>
        </main>

        <aside class="col-lg-4">
            <section class="blog-card p-3 mb-3">
                <h2 class="h5 fw-bold">التصنيفات</h2>
                <div class="list-group list-group-flush">
                    @forelse ($categories as $category)
                        <a class="list-group-item px-0 d-flex justify-content-between" href="{{ route('categories.show', $category) }}">
                            <span>{{ $category->name }}</span><span>{{ $category->posts_count }}</span>
                        </a>
                    @empty
                        <p class="text-secondary mb-0">لا توجد تصنيفات.</p>
                    @endforelse
                </div>
                <a class="btn btn-outline-success btn-sm mt-3" href="{{ route('categories.index') }}">كل التصنيفات</a>
            </section>

            @if (!$search)
                <section class="blog-card p-3 mb-3">
                <h2 class="h5 fw-bold">أحدث المقالات</h2>
                @forelse ($recentPosts as $recentPost)
                    <p class="mb-2"><a href="{{ route('post.show', $recentPost) }}">{{ $recentPost->title }}</a></p>
                @empty
                    <p class="text-secondary mb-0">لا توجد مقالات بعد.</p>
                @endforelse
                </section>

                <section class="blog-card p-3 mb-3">
                    <h2 class="h5 fw-bold">الأكثر شعبية</h2>
                    @forelse ($popularPosts as $popularPost)
                        <p class="mb-2">
                            <a href="{{ route('post.show', $popularPost) }}">{{ $popularPost->title }}</a>
                            <span class="small text-secondary">({{ $popularPost->likes_count }} إعجاب)</span>
                        </p>
                    @empty
                        <p class="text-secondary mb-0">لا توجد مقالات بعد.</p>
                    @endforelse
                </section>

                <section class="blog-card p-3">
                    <h2 class="h5 fw-bold">أحدث التعليقات</h2>
                    @forelse ($latestComments as $comment)
                        <p class="small mb-2">
                            <strong>{{ $comment->author_name }}</strong>:
                            {{ \Illuminate\Support\Str::limit($comment->content, 70) }}
                            @if ($comment->post)
                                <a href="{{ route('post.show', $comment->post) }}">{{ $comment->post->title }}</a>
                            @endif
                        </p>
                    @empty
                        <p class="text-secondary mb-0">لا توجد تعليقات بعد.</p>
                    @endforelse
                </section>
            @endif
        </aside>
    </div>
@endsection
