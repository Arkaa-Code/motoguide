@extends('layouts.app')

@section('title', 'Jadwal Perawatan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Jadwal Perawatan</h3>
            <p class="text-muted mb-0">Diurutkan dari yang paling mendesak.</p>
        </div>
        <a href="{{ route('schedules.create') }}" class="btn btn-mg">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
    </div>

    @if ($schedules->isEmpty())
        <div class="card p-4 text-center text-muted">
            Belum ada jadwal perawatan. Klik <strong>Tambah</strong> untuk membuat yang pertama.
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Motor</th>
                            <th>Perawatan</th>
                            <th>Jatuh tempo</th>
                            <th>Sisa</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($schedules as $schedule)
                            <tr>
                                <td>
                                    {{ $schedule->motorcycle->brand }} {{ $schedule->motorcycle->model }}
                                    @if (auth()->user()->isAdmin())
                                        <div class="small text-muted">{{ $schedule->motorcycle->user->name ?? '-' }}</div>
                                    @endif
                                </td>
                                <td>
                                    {{ $schedule->item_name }}
                                    <div class="small text-muted">{{ $schedule->recommendation() }}</div>
                                </td>
                                <td>{{ $schedule->dueText() }}</td>
                                <td>{{ $schedule->remainingText() }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $schedule->statusClass() }}">
                                        {{ $schedule->status() }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <form method="POST" action="{{ route('schedules.serviced', $schedule) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Tandai sudah diservis? Hitungan dimulai dari kilometer dan tanggal hari ini.')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="km" min="0" max="4294967295"
                                               value="{{ $schedule->motorcycle->current_km }}"
                                               class="form-control form-control-sm d-inline-block me-1"
                                               style="width: 95px"
                                               title="Kilometer saat servis" aria-label="Kilometer saat servis" required>
                                        <button class="btn btn-sm btn-outline-success" title="Sudah diservis">
                                            <i class="bi bi-check2-circle"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('schedules.edit', $schedule) }}"
                                       class="btn btn-sm btn-outline-secondary" title="Ubah">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('schedules.destroy', $schedule) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection