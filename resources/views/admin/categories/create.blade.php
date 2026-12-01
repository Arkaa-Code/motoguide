@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="section-eyebrow">PUSAT KONTEN / KATEGORI</span>
            <h1 class="admin-page-title">Tambah topik</h1>
            <p class="text-muted mb-0">Kelompokkan panduan agar mudah ditemukan pembaca.</p>
        </div>
        <span class="admin-header-icon"><i class="bi bi-tags"></i></span>
    </div>
    @include('admin.partials.nav')

    <div class="card admin-form-card admin-category-form-card">
        <div class="admin-form-intro">
            <span class="admin-form-intro-icon"><i class="bi bi-tag"></i></span>
            <div>
                <h2 class="h5 fw-bold mb-1">Nama kategori</h2>
                <p class="text-muted small mb-0">Nama akan digunakan sebagai label topik.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories.form', ['submitLabel' => 'Simpan kategori'])
        </form>
    </div>
@endsection
