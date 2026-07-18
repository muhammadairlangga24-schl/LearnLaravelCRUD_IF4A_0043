<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --color-purple: #6A0DAD;
        --color-orange: #FF4500;
        --color-gold: #FFD700;
        --color-pink: #FF69B4;
        --color-violet: #8A2BE2;

        --news-bg: #ffffff;
        --news-ink: #222222;
        --news-accent: var(--color-orange);
    }

    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: var(--news-bg);
        color: var(--news-ink);
    }

    a {
        text-decoration: none;
    }

    .site-header {
        border-bottom: 6px solid rgba(0,0,0,0.06);
        background: #fff;
    }

    .brand-mark {
        width: 56px;
        height: 56px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, var(--color-purple), var(--color-violet));
    }

    .site-footer {
        background: #111827;
        color: rgba(255,255,255,0.9);
    }

    .site-footer a { color: #ffffff; }
</style>
@stack('styles')
</head>
<body>
<!-- Header removed as requested -->

@yield('body')

<footer class="site-footer py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div>
            <div class="fw-bold">Kabar Burung</div>
            <small>Portal berita sederhana untuk menampilkan informasi terbaru.</small>
        </div>
        <small>&copy; {{ date('Y') }} Kabar Burung. All rights reserved.</small>
    </div>
</footer>
</body>
</html>
