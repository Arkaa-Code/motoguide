@extends('layouts.app')

@section('title', 'Motor Saya')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">{{ auth()->user()->isAdmin() ? 'Semua Motor Pengguna' : 'Motor Saya' }}</h3>
            <p class="text-muted mb-0">
                {{ auth()->user()->isAdmin() ? 'Kelola semua motor pengguna beserta riwayatnya.' : 'Kelola data motor milikmu.' }}
            </p>
        </div>
        <a href="{{ route('motorcycles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Motor
        </a>
    </div>

    @if ($motorcycles->isEmpty())
        <div class="card p-4 text-center">
            <p class="mb-3 text-muted">Belum ada data motor.</p>
            <a href="{{ route('motorcycles.create') }}" class="btn btn-primary align-self-center">Tambah Motor</a>
        </div>
    @else
        <div class="row g-3">
            @foreach ($motorcycles as $motorcycle)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100 p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h5 class="fw-bold mb-1">{{ $motorcycle->brand }} {{ $motorcycle->model }}</h5>
                                <div class="text-muted">{{ $motorcycle->year }}</div>
                                @if (auth()->user()->isAdmin())
                                    <div class="small text-primary">{{ $motorcycle->user->name ?? '-' }}</div>
                                @endif
                            </div>
                            <span class="badge text-bg-light">{{ number_format($motorcycle->current_km) }} km</span>
                        </div>
                        <div class="mt-3 small">
                            <div><span class="text-muted">Nomor polisi:</span> {{ $motorcycle->license_plate ?: '-' }}</div>
                            <div><span class="text-muted">Riwayat servis:</span> {{ $motorcycle->service_histories_count }}</div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-auto pt-3">
                            <a href="{{ route('motorcycles.service-histories.create', $motorcycle) }}"
                               class="btn btn-outline-primary btn-sm">Tambah Servis</a>
                            <a href="{{ route('motorcycles.edit', $motorcycle) }}"
                               class="btn btn-outline-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('motorcycles.destroy', $motorcycle) }}"
                                  onsubmit="return confirm('Hapus motor beserta seluruh riwayat servisnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
