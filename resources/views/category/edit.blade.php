@extends('layouts.blog')

@section('title', 'تعديل التصنيف | مدونتي')

@section('content')
    <h1 class="h3 fw-bold mb-4">تعديل التصنيف</h1>
    @include('category._form', ['category' => $category])
@endsection
