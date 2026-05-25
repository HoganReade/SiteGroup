<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seoTitle ?? $site->title }}</title>
    <meta name="description" content="{{ $seoDescription ?? $site->description }}">
    <meta name="keywords" content="{{ $seoKeywords ?? $site->keywords }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $seoTitle ?? $site->title }}">
    <meta property="og:description" content="{{ $seoDescription ?? $site->description }}">
    <meta property="og:image" content="{{ $seoImage ?? $site->logo }}">
    <meta name="robots" content="index,follow">
    <style>
        body{font-family:system-ui,-apple-system,sans-serif;margin:0;background:#f7f7f9;color:#111}
        header,main,footer{max-width:980px;margin:0 auto;padding:20px}
        nav a{margin-right:14px;color:#0b57d0;text-decoration:none}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;margin-bottom:14px}
    </style>
</head>
<body>
<header>
    <h1>{{ $site->name }}</h1>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
    </nav>
</header>
<main>@yield('content')</main>
<footer><small>© {{ date('Y') }} {{ $site->name }}</small></footer>
</body>
</html>
