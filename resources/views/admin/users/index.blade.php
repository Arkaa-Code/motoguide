@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="section-eyebrow">PUSAT KONTEN</span>
            <h1 class="admin-page-title">Data Pengguna</h1>
            <p class="text-muted mb-0">Daftar akun yang terdaftar di MotoGuide.</p>
        </div>
        <div class="admin-user-summary">
            <span class="admin-user-summary-icon"><i class="bi bi-people"></i></span>
            <span><strong>{{ $users->total() }}</strong><small>akun terdaftar</small></span>
        </div>
    </div>
    @include('admin.partials.nav')

    <div class="admin-table-heading">
        <div>
            <h2 class="h5 fw-bold mb-1">Semua pengguna</h2>
            <p class="small text-muted mb-0">Informasi akun dan peran pengguna.</p>
        </div>
    </div>

    <div class="card admin-table-card overflow-hidden">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th></tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <span class="admin-user-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</span>
                                <span class="admin-row-title d-inline-block align-middle">{{ $user->name }}</span>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="admin-role-badge {{ $user->isAdmin() ? 'admin-role-badge-admin' : '' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-5">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="admin-pagination">{{ $users->links() }}</div>
@endsection
