@extends('layouts.blog')

@section('title', 'التصنيفات | مدونتي')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold">كل التصنيفات</h1>
            <p class="text-secondary mb-0">استكشف المقالات حسب موضوعها.</p>
        </div>
        @auth
            <a class="btn btn-blog" href="{{ route('categories.create') }}">تصنيف جديد</a>
        @endauth
    </div>

    <div class="row g-3">
        @forelse ($categories as $category)
            <div class="col-md-6 col-lg-4">
                <article class="blog-card h-100 p-4">
                    <h2 class="h5 fw-bold">
                        <a class="text-dark" href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                    </h2>
                    <p class="text-secondary">{{ $category->topic }}</p>
                    <p>{{ \Illuminate\Support\Str::limit($category->bio, 120) }}</p>
                    <p class="small text-secondary">{{ $category->posts_count }} مقال</p>
                    @auth
                        <div class="d-flex gap-2">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('categories.edit', $category) }}">تعديل</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">حذف</button>
                            </form>
                        </div>
                    @endauth
                </article>
            </div>
        @empty
            <p class="blog-card p-4">لا توجد تصنيفات حتى الآن.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection
