@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')
    <h1 class="h2 fw-bold mb-1">Edit Artikel</h1>
    <p class="text-muted mb-3">Perbarui isi panduan perawatan.</p>
    @include('admin.partials.nav')

    <div class="card p-4">
        <form method="POST" action="{{ route('admin.articles.update', $article) }}">
            @csrf
            @method('PUT')
            @include('admin.articles.form', ['submitLabel' => 'Simpan perubahan'])
        </form>
    </div>
@endsection
