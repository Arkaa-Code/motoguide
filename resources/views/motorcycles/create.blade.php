@extends('layouts.app')

@section('title', 'Tambah Motor')

@section('content')
    <h3 class="fw-bold mb-1">Tambah Motor</h3>
    <p class="text-muted mb-4">Masukkan informasi motor milikmu.</p>

    <div class="card p-3 p-md-4">
        <form method="POST" action="{{ route('motorcycles.store') }}">
            @csrf
            @include('motorcycles.form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan Motor</button>
                <a href="{{ route('motorcycles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
