<nav class="sidebar text-white d-flex flex-column py-3" id="adminSidebar">
    <div class="px-4 mb-4">
        <h5 class="fw-bold mb-0"><i class="bi bi-wifi text-info me-2"></i>Antique Panel</h5>
        <small class="text-white-50">Role: {{ ucfirst(Auth::user()->role) }}</small>
    </div>
    <ul class="nav flex-column flex-grow-1">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        @if(Auth::user()->role === 'admin')
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                <i class="bi bi-router me-2"></i> Produk & Harga
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.regions.*') ? 'active' : '' }}" href="{{ route('admin.regions.index') }}">
                <i class="bi bi-geo-alt me-2"></i> Area Wilayah
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                <i class="bi bi-tags me-2"></i> Kategori Layanan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="bi bi-people me-2"></i> Kelola Pengguna
            </a>
        </li>
        @endif
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}" href="{{ route('admin.registrations.index') }}">
                <i class="bi bi-clipboard-check me-2"></i> Pendaftaran
            </a>
        </li>
    </ul>
    <div class="px-3 mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Logout
            </button>
        </form>
    </div>
</nav>
