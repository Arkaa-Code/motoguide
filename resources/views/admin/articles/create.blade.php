@extends('layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
    <h1 class="h2 fw-bold mb-1">Tambah Artikel</h1>
    <p class="text-muted mb-3">Lengkapi judul, kategori, dan isi panduan.</p>
    @include('admin.partials.nav')

    <div class="card p-4">
        <form method="POST" action="{{ route('admin.articles.store') }}">
            @csrf
            @include('admin.articles.form', ['submitLabel' => 'Simpan artikel'])
        </form>
    </div>
@endsection
