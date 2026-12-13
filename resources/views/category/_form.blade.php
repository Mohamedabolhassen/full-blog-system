@php($editing = isset($category))

<form
    method="POST"
    action="{{ $editing ? route('categories.update', $category) : route('categories.store') }}"
    class="blog-card p-4"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="name" class="form-label">اسم التصنيف</label>
        <input id="name" name="name" value="{{ old('name', $category->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="255">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="topic" class="form-label">الموضوع</label>
        <input id="topic" name="topic" value="{{ old('topic', $category->topic ?? '') }}" class="form-control @error('topic') is-invalid @enderror" required maxlength="255">
        @error('topic')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="bio" class="form-label">نبذة عن التصنيف</label>
        <textarea id="bio" name="bio" rows="5" class="form-control @error('bio') is-invalid @enderror" required>{{ old('bio', $category->bio ?? '') }}</textarea>
        @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-blog" type="submit">{{ $editing ? 'حفظ التعديلات' : 'إنشاء التصنيف' }}</button>
</form>
