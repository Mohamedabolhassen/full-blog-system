@extends('layouts.blog')

@section('title', 'تسجيل الدخول | مدونتي')

@section('content')
    <div class="row justify-content-center align-items-stretch g-0 blog-card overflow-hidden">
        <section class="col-lg-5 p-4 p-md-5 text-white d-flex flex-column justify-content-center" style="background: #121C26">
            <h1 class="display-6 fw-bold">مرحبًا بعودتك</h1>
            <p class="mb-0">سجّل الدخول لمشاركة مقالاتك وإدارة مدونتك.</p>
        </section>

        <section class="col-lg-7 p-4 p-md-5">
            <h2 class="h3 fw-bold mb-4">تسجيل الدخول</h2>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">البريد الإلكتروني</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">كلمة المرور</label>
                    <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check mb-3">
                    <input id="remember" name="remember" type="checkbox" class="form-check-input">
                    <label for="remember" class="form-check-label">تذكرني</label>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
                    <button class="btn btn-blog px-4" type="submit">تسجيل الدخول</button>
                </div>
            </form>

            @if (Route::has('register'))
                <p class="mt-4 mb-0">ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب جديد</a></p>
            @endif
        </section>
    </div>
@endsection
