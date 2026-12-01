@extends('layouts.app')

@section('title', 'Kelola Artikel')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="section-eyebrow">PUSAT KONTEN</span>
            <h1 class="admin-page-title">Kelola Panduan</h1>
            <p class="text-muted mb-0">Tulis dan perbarui artikel perawatan motor.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-mg admin-primary-action">
            <i class="bi bi-plus-lg me-1"></i> Tambah artikel
        </a>
    </div>

    @include('admin.partials.nav')

    <div class="admin-table-heading">
        <div>
            <h2 class="h5 fw-bold mb-1">Semua artikel</h2>
            <p class="small text-muted mb-0">Kelola konten panduan yang tampil untuk pengguna.</p>
        </div>
        <span class="admin-count-badge"><i class="bi bi-journal-check me-2"></i>{{ $articles->total() }} artikel</span>
    </div>

    <div class="card admin-table-card overflow-hidden">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Diperbarui</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td>
                                <span class="admin-row-title">{{ $article->title }}</span>
                                <span class="admin-row-subtitle">/{{ $article->slug }}</span>
                            </td>
                            <td><span class="admin-category-pill">{{ $article->category->name }}</span></td>
                            <td class="text-muted">{{ $article->updated_at->translatedFormat('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('guides.show', $article->slug) }}" class="btn btn-sm btn-admin-icon" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-admin-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-admin-icon btn-admin-icon-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-5">Belum ada artikel. Tambahkan panduan pertamamu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-pagination">{{ $articles->links() }}</div>
@endsection
