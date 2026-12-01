@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <div class="guide-reading-shell">
        <a href="{{ route('guides.index', ['kategori' => $article->category->slug]) }}"
           class="guide-back-link">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke panduan
        </a>

        <article class="card guide-article mt-3">
            <header class="guide-article-header">
                <span class="guide-article-category"><i class="bi bi-bookmark-star me-2"></i>{{ $article->category->name }}</span>
                <h1 class="guide-article-title">{{ $article->title }}</h1>
                <div class="guide-article-meta">
                    <span><i class="bi bi-calendar3 me-2"></i>Diperbarui {{ $article->updated_at->translatedFormat('d F Y') }}</span>
                    <span><i class="bi bi-patch-check me-2"></i>Panduan perawatan MotoGuide</span>
                </div>
            </header>
            <div class="card-body guide-article-body">
                <div class="guide-content">{!! nl2br(e($article->content)) !!}</div>
                <div class="guide-article-tip">
                    <i class="bi bi-lightbulb"></i>
                    <p class="mb-0"><strong>Catatan:</strong> Selalu ikuti buku manual motor dan konsultasikan ke teknisi bila ragu.</p>
                </div>
                <a href="{{ route('guides.index', ['kategori' => $article->category->slug]) }}" class="guide-related-link">
                    Lihat panduan {{ strtolower($article->category->name) }} lainnya
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </article>
    </div>
@endsection
