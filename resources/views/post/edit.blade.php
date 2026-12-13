@extends('layouts.blog')

@section('title', 'تعديل المقال | مدونتي')

@section('content')
    <h1 class="h3 fw-bold mb-4">تعديل المقال</h1>
    @include('post._form', ['post' => $post])
@endsection
