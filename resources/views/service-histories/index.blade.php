@extends('layouts.app')

@section('title', 'Riwayat Servis')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Servis</h3>
            <p class="text-muted mb-0">Catatan servis untuk motor-motormu.</p>
        </div>
        <a href="{{ route('motorcycles.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Riwayat Servis
        </a>
    </div>

    @if ($serviceHistories->isEmpty())
        <div class="card p-4 text-center">
            <p class="mb-3 text-muted">Belum ada riwayat servis.</p>
            <a href="{{ route('motorcycles.index') }}" class="btn btn-primary align-self-center">Pilih Motor</a>
        </div>
    @else
        <div class="table-responsive card">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Motor</th>
                        <th>Jenis Servis</th>
                        <th>Km</th>
                        <th>Komponen</th>
                        <th class="text-end">Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($serviceHistories as $serviceHistory)
                        <tr>
                            <td>{{ $serviceHistory->service_date->format('d/m/Y') }}</td>
                            <td>
                                {{ $serviceHistory->motorcycle->brand }} {{ $serviceHistory->motorcycle->model }}
                                @if (auth()->user()->isAdmin())
                                    <div class="small text-muted">{{ $serviceHistory->motorcycle->user->name ?? '-' }}</div>
                                @endif
                            </td>
                            <td>{{ $serviceHistory->service_type }}</td>
                            <td>{{ number_format($serviceHistory->km) }}</td>
                            <td>{{ $serviceHistory->replaced_parts ?: '-' }}</td>
                            <td class="text-end">Rp {{ number_format($serviceHistory->cost, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline-secondary btn-sm"
                                       href="{{ route('motorcycles.service-histories.edit', [$serviceHistory->motorcycle, $serviceHistory]) }}">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('motorcycles.service-histories.destroy', [$serviceHistory->motorcycle, $serviceHistory]) }}"
                                          onsubmit="return confirm('Hapus riwayat servis ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $serviceHistories->links() }}</div>
    @endif
@endsection
