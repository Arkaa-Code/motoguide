@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
        <div>
            <h1 class="h2 fw-bold mb-1">Kelola Kategori</h1>
            <p class="text-muted mb-0">Atur kategori yang digunakan untuk mengelompokkan panduan.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-mg">
            <i class="bi bi-plus-lg me-1"></i> Tambah kategori
        </a>
    </div>

    @include('admin.partials.nav')
    @error('category')<div class="alert alert-danger">{{ $message }}</div>@enderror

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Nama kategori</th><th>Artikel</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>{{ $category->articles_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini? Kategori yang masih memiliki artikel tidak dapat dihapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash me-1"></i> Hapus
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
    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
