@extends('layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="section-eyebrow">PUSAT KONTEN / ARTIKEL</span>
            <h1 class="admin-page-title">Tulis panduan baru</h1>
            <p class="text-muted mb-0">Bagikan tips perawatan yang bermanfaat untuk pengendara.</p>
        </div>
        <span class="admin-header-icon"><i class="bi bi-journal-plus"></i></span>
    </div>
    @include('admin.partials.nav')

    <div class="card admin-form-card">
        <div class="admin-form-intro">
            <span class="admin-form-intro-icon"><i class="bi bi-pencil-square"></i></span>
            <div>
                <h2 class="h5 fw-bold mb-1">Detail artikel</h2>
                <p class="text-muted small mb-0">Kolom bertanda wajib diisi sebelum artikel disimpan.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.articles.store') }}">
            @csrf
            @include('admin.articles.form', ['submitLabel' => 'Simpan artikel'])
        </form>
    </div>
@endsection
