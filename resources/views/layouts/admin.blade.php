<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') - {{ config('app.name') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        @media (min-width: 768px) {
            .admin-sidebar { position: sticky; top: 0; height: 100vh; overflow-y: auto; }
        }
    </style>
</head>
<body>

@auth
    <div class="row g-0 min-vh-100">
        <aside class="admin-sidebar col-md-3 col-lg-2 d-flex flex-column bg-light border-end p-3">
            <div class="h5 mb-3">{{ config('app.name') }}</div>

            <nav class="nav nav-pills flex-column">
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active bg-dark' : 'text-dark' }}" href="{{ route('admin.products.index') }}">Kelola Produk</a>
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active bg-dark' : 'text-dark' }}" href="{{ route('admin.settings.edit') }}">Info Usaha</a>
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