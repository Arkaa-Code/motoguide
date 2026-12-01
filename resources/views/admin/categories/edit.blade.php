@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <h1 class="h2 fw-bold mb-1">Edit Kategori</h1>
    <p class="text-muted mb-3">Perbarui nama kategori panduan.</p>
    @include('admin.partials.nav')

    <div class="card p-4">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories.form', ['submitLabel' => 'Simpan perubahan'])
        </form>
    </div>
@endsection
