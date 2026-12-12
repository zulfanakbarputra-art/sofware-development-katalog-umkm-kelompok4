<div class="d-flex flex-column h-100 p-3 p-lg-4">
    <a class="ad-brand" href="{{ route('admin.products.index') }}">
        <span class="ad-brand-mark"><i class="bi bi-basket2-fill"></i></span>
        <span class="font-heading fw-bold fs-5 lh-1">Indo Jamur<small>Panel Admin</small></span>
    </a>

    <div class="ad-nav-label">Menu</div>
    <nav>
        <a class="ad-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
            <i class="bi bi-grid-fill"></i> Kelola Produk
        </a>
        <a class="ad-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">
            <i class="bi bi-shop"></i> Info Usaha
        </a>
        <a class="ad-nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right"></i> Lihat Website
        </a>
    </nav>

    <div class="mt-auto pt-4">
        <div class="ad-user">
            <div class="ad-avatar">{{ strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            <div>
                <div class="ad-user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div class="ad-user-mail">{{ auth()->user()->email ?? '' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-light w-100" type="submit"><i class="bi bi-box-arrow-left me-1"></i> Keluar</button>
        </form>
    </div>
</div>
