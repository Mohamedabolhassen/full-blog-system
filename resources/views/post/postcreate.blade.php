@extends('layouts.blog')

@section('title', 'إنشاء مقال | مدونتي')

@section('content')
    <h1 class="h3 fw-bold mb-4">إنشاء مقال جديد</h1>
    @include('post._form', ['post' => null])
@endsection
