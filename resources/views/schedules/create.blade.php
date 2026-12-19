@extends('layouts.app')

@section('title', 'Tambah Jadwal Perawatan')

@section('content')
    <h3 class="fw-bold mb-4">Tambah Jadwal Perawatan</h3>

    @if ($motorcycles->isEmpty())
        <div class="alert alert-warning">
            Kamu belum punya data motor. Tambahkan motor dulu sebelum membuat jadwal.
        </div>
    @else
        <div class="card p-4" style="max-width: 720px;">
            <form method="POST" action="{{ route('schedules.store') }}">
                @csrf
                @include('schedules._form')
                <button type="submit" class="btn btn-mg">Simpan</button>
                <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    @endif
@endsection