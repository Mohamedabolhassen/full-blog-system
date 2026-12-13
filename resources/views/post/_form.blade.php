@php($editing = $post !== null)

<form
    method="POST"
    action="{{ $editing ? route('post.update', $post) : route('post.store') }}"
    enctype="multipart/form-data"
    class="blog-card p-4"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">عنوان المقال</label>
        <input id="title" name="title" value="{{ old('title', $post?->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required maxlength="255">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="slug" class="form-label">الرابط المختصر</label>
        <input id="slug" name="slug" value="{{ old('slug', $post?->slug ?? '') }}" class="form-control @error('slug') is-invalid @enderror" required maxlength="255">
        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">التصنيف</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">اختر التصنيف</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $post?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">صورة المقال</label>
        @if ($post?->image)
            <div class="mb-2"><img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" style="max-width: 180px" class="rounded"></div>
        @endif
        <input id="image" name="image" type="file" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="published_at" class="form-label">تاريخ النشر</label>
        <input
            id="published_at"
            name="published_at"
            type="datetime-local"
            value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}"
            class="form-control @error('published_at') is-invalid @enderror"
        >
        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-check form-switch mb-3">
        <input type="hidden" name="is_featured" value="0">
        <input
            id="is_featured"
            name="is_featured"
            type="checkbox"
            value="1"
            class="form-check-input"
            @checked(old('is_featured', $post?->is_featured ?? false))
        >
        <label for="is_featured" class="form-check-label">مقال مميز</label>
    </div>

    <div class="mb-3">
        <label for="content" class="form-label">محتوى المقال</label>
        <textarea id="content" name="content" rows="10" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $post?->content ?? '') }}</textarea>
        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-blog" type="submit">{{ $editing ? 'حفظ التعديلات' : 'نشر المقال' }}</button>
</form>
