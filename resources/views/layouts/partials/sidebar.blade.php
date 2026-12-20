<div class="p-3 d-flex flex-column h-100">
    <a href="{{ route('dashboard') }}" class="mg-brand mb-4 d-block">
        <i class="bi bi-wrench-adjustable-circle-fill"></i> MotoGuide
    </a>

    <ul class="nav flex-column mg-nav">
        <li>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li>
            <a class="nav-link {{ request()->routeIs('motorcycles.index', 'motorcycles.create', 'motorcycles.edit') ? 'active' : '' }}"
               href="{{ route('motorcycles.index') }}">
                <i class="bi bi-bicycle"></i> {{ auth()->user()->isAdmin() ? 'Semua Motor' : 'Motor Saya' }}
            </a>
        </li>
        <li>
            <a class="nav-link {{ request()->routeIs('service-histories.*', 'motorcycles.service-histories.*') ? 'active' : '' }}"
               href="{{ route('service-histories.index') }}">
                <i class="bi bi-journal-text"></i> Riwayat Servis
            </a>
        </li>
                <li>
            <a class="nav-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}"
               href="{{ route('schedules.index') }}">
                <i class="bi bi-bell"></i> Jadwal Perawatan
            </a>
        </li>
        <li>
            <a class="nav-link {{ request()->routeIs('guides.*') ? 'active' : '' }}"
               href="{{ route('guides.index') }}">
                <i class="bi bi-book"></i> Panduan Perawatan
            </a>
        </li>

        @if (auth()->user()->isAdmin())
            <li class="mt-3 small text-uppercase text-white-50 px-2">Admin</li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"
                   href="{{ route('admin.articles.index') }}">
                    <i class="bi bi-gear"></i> Kelola Artikel
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                   href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags"></i> Kelola Kategori
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                   href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people"></i> Data Pengguna
                </a>
            </li>
        @endif
    </ul>

    <div class="mt-auto pt-3 border-top border-secondary">
        <div class="small mb-2">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</div>