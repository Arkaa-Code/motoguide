@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <a href="{{ route('guides.index', ['kategori' => $article->category->slug]) }}"
       class="text-decoration-none fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke panduan
    </a>

    <article class="card guide-article mt-3">
        <div class="card-body p-4 p-md-5">
            <span class="badge rounded-pill text-bg-light mb-3">{{ $article->category->name }}</span>
            <h1 class="display-6 fw-bold mb-2">{{ $article->title }}</h1>
            <p class="text-muted small mb-4">
                Diperbarui {{ $article->updated_at->translatedFormat('d F Y') }}
            </p>
            <div class="guide-content">{!! nl2br(e($article->content)) !!}</div>
        </div>
    </article>
@endsection
