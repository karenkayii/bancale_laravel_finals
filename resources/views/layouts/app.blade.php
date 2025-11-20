<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BrewBazaar')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(200deg, #fdf6f0, #f3e4dc 65%);
            color: #2c1f1a;
        }
        .hero-gradient {
            background: linear-gradient(120deg, #382d2a, #c8a16d 58%, #f7efea), url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1400&q=80') center/cover;
            color: #fff;
        }
        .card-cream {
            background: #fbf6f2;
            border: 1px solid rgba(0,0,0,0.08);
        }
        .text-brown {
            color: #6b4f4f;
        }
        .badge-status {
            font-size: 0.85rem;
        }
        .coffee-nav {
            background: linear-gradient(135deg, #2b1b17, #563627);
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .coffee-nav .nav-link {
            color: #f7ede4 !important;
            font-weight: 500;
        }
        .coffee-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80') center/cover;
            opacity: 0.08;
            border-radius: 0.75rem;
            pointer-events: none;
        }
        .coffee-card-body {
            position: relative;
            z-index: 1;
        }
        .coffee-card {
            position: relative;
            overflow: hidden;
            border-radius: 0.75rem;
        }
        .pagination {
            justify-content: center;
        }
        .pagination .page-item:first-child,
        .pagination .page-item:last-child {
            display: none;
        }
        .pagination .page-link[rel="prev"],
        .pagination .page-link[rel="next"] {
            display: none;
        }
        .btn-cancel {
            color: #fdf6f0;
            background: transparent;
            border: none;
            padding: 0;
            font-weight: 500;
            text-decoration: underline;
            text-decoration-thickness: 2px;
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark coffee-nav shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('landing') }}">BrewBazaar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}"><i class="bi bi-house-fill"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('brews.index') }}"><i class="bi bi-cup-hot-fill"></i> Brews</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('events.index') }}"><i class="bi bi-calendar-event-fill"></i> Events</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}"><i class="bi bi-basket3-fill"></i> Orders</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="py-5">
    <div class="container">
        @include('partials.alerts')
        @yield('content')
    </div>
</main>
<footer class="py-4 border-top" style="background:#2d1f18 url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=80') center/cover; color:#fdf6f0; position:sticky; bottom:0; width:100%; z-index:1010;">
    <div class="container text-center">
        <p class="mb-0">© {{ date('Y') }} BrewBazaar · Crafted for local home brewers & drink lovers.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
