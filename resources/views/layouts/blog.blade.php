<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مدونتي')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body { background: #F7F8FA; color: #121C26; font-family: 'Cairo', sans-serif; }
        .blog-card { background: #fff; border: 1px solid #E5E7EB; border-radius: 14px; }
        .btn-blog { background: #10A36C; border-color: #10A36C; color: #fff; }
        .btn-blog:hover { background: #0D8A5B; border-color: #0D8A5B; color: #fff; }
    </style>
</head>
<body>
    <header class="navbar navbar-expand-lg navbar-dark" style="background: #121C26">
        <div class="container py-2">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">مدونتي</a>
            <nav class="d-flex align-items-center flex-wrap gap-3">
                <a class="text-white text-decoration-none" href="{{ route('home') }}">الرئيسية</a>
                <a class="text-white text-decoration-none" href="{{ route('categories.index') }}">التصنيفات</a>
                @auth
                    <a class="text-white text-decoration-none" href="{{ route('dashboard') }}">لوحة التحكم</a>
                    <a class="text-white text-decoration-none" href="{{ route('post.create') }}">مقال جديد</a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button class="btn btn-sm btn-outline-light" type="submit">تسجيل الخروج</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-blog" href="{{ route('login') }}">تسجيل الدخول</a>
                @endauth
            </nav>
        </div>
    </header>
    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
