@extends('layouts.app')

@section('title', 'Panduan Perawatan')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <span class="text-uppercase small fw-semibold text-mg">Rawat motor, perjalanan lebih tenang</span>
            <h1 class="h2 fw-bold mt-1 mb-1">Panduan Perawatan</h1>
            <p class="text-muted mb-0">Tips praktis untuk menjaga motormu tetap nyaman dan siap digunakan.</p>
        </div>
        <form method="GET" action="{{ route('guides.index') }}" class="d-flex gap-2">
            <label class="visually-hidden" for="kategori">Filter kategori</label>
            <select class="form-select" id="kategori" name="kategori" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <noscript><button class="btn btn-mg" type="submit">Filter</button></noscript>
        </form>
    </div>

    @if ($filterError)
        <div class="alert alert-warning">{{ $filterError }}</div>
    @endif

    <div class="row g-3">
        @forelse ($articles as $article)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 guide-card">
                    <div class="card-body d-flex flex-column p-4">
                        <span class="badge rounded-pill text-bg-light align-self-start mb-3">
                            {{ $article->category->name }}
                        </span>
                        <h2 class="h5 fw-bold">{{ $article->title }}</h2>
                        <p class="text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($article->content, 150) }}</p>
                        <a href="{{ route('guides.show', $article->slug) }}" class="text-decoration-none fw-semibold">
                            Baca panduan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-5 text-center">
                    <i class="bi bi-journal-x fs-1 text-mg"></i>
                    <h2 class="h5 mt-3">Belum ada artikel</h2>
                    <p class="text-muted mb-0">Coba pilih kategori lain atau kembali lagi nanti.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $articles->links() }}</div>
@endsection
