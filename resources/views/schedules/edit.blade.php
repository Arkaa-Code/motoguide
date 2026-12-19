@extends('layouts.app')

@section('title', 'Ubah Jadwal Perawatan')

@section('content')
    <h3 class="fw-bold mb-4">Ubah Jadwal Perawatan</h3>

    <div class="card p-4" style="max-width: 720px;">
        <form method="POST" action="{{ route('schedules.update', $schedule) }}">
            @csrf
            @method('PUT')
            @include('schedules._form')
            <button type="submit" class="btn btn-mg">Perbarui</button>
            <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
@endsection