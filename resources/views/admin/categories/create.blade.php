@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <h1 class="h2 fw-bold mb-1">Tambah Kategori</h1>
    <p class="text-muted mb-3">Nama kategori akan dibuat menjadi alamat tautan yang ramah dibaca.</p>
    @include('admin.partials.nav')

    <div class="card p-4">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories.form', ['submitLabel' => 'Simpan kategori'])
        </form>
    </div>
@endsection
