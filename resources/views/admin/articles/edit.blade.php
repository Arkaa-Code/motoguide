@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="section-eyebrow">PUSAT KONTEN / ARTIKEL</span>
            <h1 class="admin-page-title">Perbarui panduan</h1>
            <p class="text-muted mb-0">Sunting artikel agar informasinya selalu relevan.</p>
        </div>
        <span class="admin-header-icon"><i class="bi bi-journal-richtext"></i></span>
    </div>
    @include('admin.partials.nav')

    <div class="card admin-form-card">
        <div class="admin-form-intro">
            <span class="admin-form-intro-icon"><i class="bi bi-pencil-square"></i></span>
            <div>
                <h2 class="h5 fw-bold mb-1">Edit konten</h2>
                <p class="text-muted small mb-0">{{ $article->title }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.articles.update', $article) }}">
            @csrf
            @method('PUT')
            @include('admin.articles.form', ['submitLabel' => 'Simpan perubahan'])
        </form>
    </div>
@endsection
