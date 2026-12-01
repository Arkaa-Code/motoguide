@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="section-eyebrow">PUSAT KONTEN</span>
            <h1 class="admin-page-title">Kelola Kategori</h1>
            <p class="text-muted mb-0">Atur kategori yang digunakan untuk mengelompokkan panduan.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-mg admin-primary-action">
            <i class="bi bi-plus-lg me-1"></i> Tambah kategori
        </a>
    </div>

    @include('admin.partials.nav')
    @error('category')<div class="alert alert-danger">{{ $message }}</div>@enderror

    <div class="admin-table-heading">
        <div>
            <h2 class="h5 fw-bold mb-1">Topik perawatan</h2>
            <p class="small text-muted mb-0">Atur kategori agar panduan mudah ditemukan.</p>
        </div>
        <span class="admin-count-badge"><i class="bi bi-tags me-2"></i>{{ $categories->total() }} kategori</span>
    </div>

    <div class="card admin-table-card overflow-hidden">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr><th>Nama kategori</th><th>Artikel</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                <span class="admin-category-icon"><i class="bi bi-tag"></i></span>
                                <span class="admin-row-title d-inline-block align-middle">{{ $category->name }}</span>
                            </td>
                            <td><span class="admin-category-pill">{{ $category->articles_count }} artikel</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-admin-icon">
                                    <i class="bi bi-pencil me-1"></i><span>Edit</span>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini? Kategori yang masih memiliki artikel tidak dapat dihapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-admin-icon btn-admin-icon-danger">
                                        <i class="bi bi-trash me-1"></i><span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-5">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="admin-pagination">{{ $categories->links() }}</div>
@endsection
