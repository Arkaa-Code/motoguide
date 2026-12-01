<nav class="nav nav-pills admin-nav mb-4" aria-label="Navigasi pengelolaan">
    <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"
       href="{{ route('admin.articles.index') }}"><i class="bi bi-journal-richtext"></i>Artikel</a>
    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
       href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i>Kategori</a>
    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
       href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i>Pengguna</a>
</nav>
