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
            {{-- TODO (B): ganti # dengan route('motorcycles.index') --}}
            <a class="nav-link" href="#"><i class="bi bi-bicycle"></i> Motor Saya</a>
        </li>
        <li>
            {{-- TODO (B): ganti # dengan route riwayat servis --}}
            <a class="nav-link" href="#"><i class="bi bi-journal-text"></i> Riwayat Servis</a>
        </li>
        <li>
            {{-- TODO (C): ganti # dengan route daftar panduan --}}
            <a class="nav-link" href="#"><i class="bi bi-book"></i> Panduan Perawatan</a>
        </li>

        @if (auth()->user()->isAdmin())
            <li class="mt-3 small text-uppercase text-white-50 px-2">Admin</li>
            <li>
                {{-- TODO (C): ganti # dengan route admin --}}
                <a class="nav-link" href="#"><i class="bi bi-gear"></i> Kelola Panduan</a>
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