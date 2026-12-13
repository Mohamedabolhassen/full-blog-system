@extends('layouts.blog')

@section('title', 'إنشاء تصنيف | مدونتي')

@section('content')
    <h1 class="h3 fw-bold mb-4">إنشاء تصنيف جديد</h1>
    @include('category._form')
@endsection
