<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - TechMeets Blog</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        nav a { margin-right: 15px; }
        .success { background: #d4edda; padding: 10px; margin: 10px 0; }
        .error { color: red; }
        article { border-bottom: 1px solid #ddd; padding: 10px 0; }
        input, textarea { width: 100%; padding: 6px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="/posts">ブログ</a>
            <a href="/products">商品</a>
            <a href="/events">イベント</a>
            <a href="/reservations">予約一覧</a>
        </nav>
    </header>

    <main>
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>