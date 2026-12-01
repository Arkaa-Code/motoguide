<nav class="nav nav-pills admin-nav mb-4">
    <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"
       href="{{ route('admin.articles.index') }}">Artikel</a>
    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
       href="{{ route('admin.categories.index') }}">Kategori</a>
    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
       href="{{ route('admin.users.index') }}">Pengguna</a>
</nav>
