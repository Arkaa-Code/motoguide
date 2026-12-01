@extends('layouts.app')

@section('title', 'Tambah Riwayat Servis')

@section('content')
    <h3 class="fw-bold mb-1">Tambah Riwayat Servis</h3>
    <p class="text-muted mb-4">{{ $motorcycle->brand }} {{ $motorcycle->model }}</p>

    <div class="card p-3 p-md-4">
        <form method="POST" action="{{ route('motorcycles.service-histories.store', $motorcycle) }}">
            @csrf
            @include('service-histories.form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan Riwayat</button>
                <a href="{{ route('service-histories.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
