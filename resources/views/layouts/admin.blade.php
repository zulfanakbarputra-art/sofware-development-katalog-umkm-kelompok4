<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=DM+Sans:opsz,wght@9..40,400..700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        @media (min-width: 768px) {
            .admin-sidebar { position: sticky; top: 0; height: 100vh; overflow-y: auto; }
        }
    </style>
</head>
<body class="admin">

@auth
    <div class="row g-0 min-vh-100">
        <aside class="admin-sidebar col-md-3 col-lg-2 d-flex flex-column border-end p-3">
            <a class="admin-brand d-block mb-3" href="{{ route('admin.products.index') }}">
                <img src="{{ asset('images/logo-indo-jamur-crispy.svg') }}" alt="{{ config('app.name') }}" class="admin-logo">
            </a>

            <nav class="nav nav-pills flex-column">
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">Kelola Produk</a>
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">Info Usaha</a>
            </nav>

            <form class="mt-auto pt-3" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-outline-dark w-100" type="submit">Keluar</button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
@stack('scripts')
</body>
</html>