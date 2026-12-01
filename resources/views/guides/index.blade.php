@extends('layouts.app')

@section('title', 'Panduan Perawatan')

@section('content')
    <section class="guide-hero mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="guide-hero-kicker"><i class="bi bi-stars me-2"></i>Rawat motor, perjalanan lebih tenang</span>
                <h1 class="guide-hero-title">Lebih kenal motormu.<br><span>Lebih siap di jalan.</span></h1>
                <p class="guide-hero-copy">
                    Panduan perawatan sederhana dan terpercaya untuk menemani setiap kilometer perjalananmu.
                </p>
                <div class="guide-hero-meta">
                    <span><i class="bi bi-journal-check"></i>{{ $articles->total() }} panduan praktis</span>
                    <span><i class="bi bi-grid"></i>{{ $categories->count() }} topik perawatan</span>
                </div>
                <a href="#daftar-panduan" class="btn btn-guide-hero mt-4">
                    Jelajahi panduan <i class="bi bi-arrow-down ms-2"></i>
                </a>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="guide-hero-art" aria-hidden="true">
                    <div class="guide-hero-orbit"></div>
                    <div class="guide-hero-bike"><i class="bi bi-bicycle"></i></div>
                    <span class="guide-float-icon guide-float-oil"><i class="bi bi-droplet-half"></i></span>
                    <span class="guide-float-icon guide-float-gear"><i class="bi bi-gear-wide-connected"></i></span>
                    <span class="guide-float-icon guide-float-shield"><i class="bi bi-shield-check"></i></span>
                    <div class="guide-hero-note">
                        <span class="guide-note-check"><i class="bi bi-check-lg"></i></span>
                        <span><strong>Perawatan rutin</strong><small>Motor lebih siap berpetualang</small></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($filterError)
        <div class="alert alert-warning">{{ $filterError }}</div>
    @endif

    <section id="daftar-panduan" class="guide-list-section">
        <div class="guide-list-heading">
            <div>
                <span class="section-eyebrow">MULAI DARI SINI</span>
                <h2 class="h3 fw-bold mb-1">Pilih topik perawatan</h2>
                <p class="text-muted mb-0">Langkah kecil untuk menjaga motor tetap prima.</p>
            </div>
            <form method="GET" action="{{ route('guides.index') }}" class="guide-filter">
                <label class="guide-filter-label" for="kategori"><i class="bi bi-funnel me-2"></i>Filter topik</label>
                <select class="form-select" id="kategori" name="kategori" onchange="this.form.submit()">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <noscript><button class="btn btn-mg mt-2" type="submit">Filter</button></noscript>
            </form>
        </div>

        <div class="row g-3">
        @forelse ($articles as $article)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 guide-card">
                    @php
                        $categoryIcon = match ($article->category->slug) {
                            'oli-mesin' => 'bi-droplet-half',
                            'cvt' => 'bi-gear-wide-connected',
                            'rantai-dan-gear' => 'bi-link-45deg',
                            'sistem-pengereman' => 'bi-shield-check',
                            'ban' => 'bi-record-circle',
                            'aki' => 'bi-lightning-charge',
                            'busi' => 'bi-fire',
                            'filter-udara' => 'bi-wind',
                            default => 'bi-wrench-adjustable',
                        };
                    @endphp
                    <div class="card-body d-flex flex-column p-4">
                        <div class="guide-card-top">
                            <span class="guide-card-icon"><i class="bi {{ $categoryIcon }}"></i></span>
                            <span class="guide-card-category">{{ $article->category->name }}</span>
                        </div>
                        <h3 class="guide-card-title">{{ $article->title }}</h3>
                        <p class="guide-card-copy flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($article->content, 145) }}
                        </p>
                        <a href="{{ route('guides.show', $article->slug) }}" class="guide-card-link">
                            Baca panduan <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-5 text-center">
                    <i class="bi bi-journal-x fs-1 text-mg"></i>
                    <h2 class="h5 mt-3">Panduan belum tersedia</h2>
                    <p class="text-muted mb-0">Coba pilih topik lain atau kembali lagi nanti.</p>
                </div>
            </div>
        @endforelse
        </div>

        <div class="guide-pagination">{{ $articles->links() }}</div>
    </section>
@endsection
