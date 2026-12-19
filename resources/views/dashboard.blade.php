@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-0">Halo, {{ auth()->user()->name }} 👋</h3>
            <p class="text-muted mb-0">Ringkasan kondisi motormu.</p>
        </div>

        @if ($motorcycles->count() > 1)
            <form method="GET" action="{{ route('dashboard') }}">
                <select name="motor" class="form-select" onchange="this.form.submit()">
                    @foreach ($motorcycles as $m)
                        <option value="{{ $m->id }}" @selected($motorcycle->id == $m->id)>
                            {{ $m->brand }} {{ $m->model }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if (! $motorcycle)
        {{-- Belum punya motor --}}
        <div class="card p-4 text-center">
            <i class="bi bi-bicycle fs-1 text-mg"></i>
            <h5 class="mt-2">Kamu belum menambahkan motor</h5>
            <p class="text-muted">Tambahkan data motor dulu untuk melihat jadwal servis.</p>
            @if (Route::has('motorcycles.create'))
                <a href="{{ route('motorcycles.create') }}" class="btn btn-mg mx-auto">Tambah Motor</a>
            @endif
        </div>
    @else
        {{-- Kartu ringkasan --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card p-3 h-100">
                    <div class="text-muted small">Motor</div>
                    <div class="fs-5 fw-bold text-mg">{{ $motorcycle->brand }} {{ $motorcycle->model }}</div>
                    <div class="small text-muted">
                        {{ $motorcycle->year }}
                        @if ($motorcycle->license_plate) · {{ $motorcycle->license_plate }} @endif
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card p-3 h-100">
                    <div class="text-muted small">Kilometer terakhir</div>
                    <div class="fs-3 fw-bold text-mg">
                        {{ number_format($motorcycle->current_km, 0, ',', '.') }} <small class="fs-6">km</small>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card p-3 h-100">
                    <div class="text-muted small">Servis berikutnya</div>
                    @if ($nextSchedule)
                        <div class="fs-5 fw-bold text-mg">{{ $nextSchedule->item_name }}</div>
                        <div class="small text-muted">{{ $nextSchedule->dueText() }}</div>
                    @else
                        <div class="fs-5 fw-bold text-muted">-</div>
                        <div class="small text-muted">Belum ada jadwal</div>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card p-3 h-100">
                    <div class="text-muted small">Status perawatan</div>
                    @if ($overallLevel !== null)
                        <div>
                            <span class="badge fs-6 text-bg-{{ \App\Models\MaintenanceSchedule::STATUS_CLASSES[$overallLevel] }}">
                                {{ \App\Models\MaintenanceSchedule::STATUS_LABELS[$overallLevel] }}
                            </span>
                        </div>
                    @else
                        <div class="fs-5 fw-bold text-muted">-</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-3">
            {{-- Pengingat --}}
            <div class="col-12 col-lg-6">
                <div class="card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Pengingat Perawatan</h5>
                        <a href="{{ route('schedules.index') }}" class="small">Kelola jadwal</a>
                    </div>

                    @forelse ($schedules as $schedule)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <strong>{{ $schedule->item_name }}</strong>
                                <span class="badge text-bg-{{ $schedule->statusClass() }}">{{ $schedule->status() }}</span>
                            </div>
                            <div class="small text-muted">{{ $schedule->recommendation() }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Belum ada jadwal perawatan.
                            <a href="{{ route('schedules.create') }}">Buat jadwal</a>
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Riwayat servis terbaru --}}
            <div class="col-12 col-lg-6">
                <div class="card p-3 h-100">
                    <h5 class="fw-bold mb-3">Riwayat Servis Terbaru</h5>

                    @forelse ($latestServices as $service)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $service->service_type }}</strong>
                                <span class="small text-muted">{{ $service->service_date->format('d/m/Y') }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ number_format($service->km, 0, ',', '.') }} km
                                · Rp {{ number_format($service->cost, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada riwayat servis.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
@endsection