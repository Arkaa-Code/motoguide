@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')
    <h1 class="h2 fw-bold mb-1">Data Pengguna</h1>
    <p class="text-muted mb-3">Daftar akun yang terdaftar di MotoGuide.</p>
    @include('admin.partials.nav')

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th></tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->isAdmin() ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->translatedFormat('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-5">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection
