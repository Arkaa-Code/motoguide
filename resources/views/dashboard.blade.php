@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="fw-bold mb-1">Halo, {{ auth()->user()->name }} 👋</h3>
    <p class="text-muted mb-4">Ringkasan motor dan jadwal servismu akan tampil di sini.</p>

    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card p-3">
                <div class="text-muted small">Kilometer terakhir</div>
                <div class="fs-3 fw-bold text-mg">-</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card p-3">
                <div class="text-muted small">Servis berikutnya</div>
                <div class="fs-3 fw-bold text-mg">-</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card p-3">
                <div class="text-muted small">Status</div>
                <div class="fs-3 fw-bold text-mg">-</div>
            </div>
        </div>
    </div>
@endsection