@php $s = $schedule ?? null; @endphp

<div class="mb-3">
    <label for="motorcycle_id" class="form-label">Motor</label>
    <select name="motorcycle_id" id="motorcycle_id"
            class="form-select @error('motorcycle_id') is-invalid @enderror" required>
        <option value="">-- Pilih motor --</option>
        @foreach ($motorcycles as $m)
            <option value="{{ $m->id }}" @selected(old('motorcycle_id', $s?->motorcycle_id) == $m->id)>
                {{ $m->brand }} {{ $m->model }} ({{ $m->license_plate ?? 'tanpa plat' }})
                @if (auth()->user()->isAdmin() && $m->user)
                    - {{ $m->user->name }}
                @endif
            </option>
        @endforeach
    </select>
    @error('motorcycle_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="item_name" class="form-label">Nama perawatan</label>
    <input type="text" name="item_name" id="item_name" placeholder="Contoh: Ganti oli mesin"
           class="form-control @error('item_name') is-invalid @enderror"
           value="{{ old('item_name', $s?->item_name) }}" required>
    @error('item_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="interval_km" class="form-label">Setiap berapa km (opsional)</label>
        <input type="number" name="interval_km" id="interval_km" min="1" placeholder="Contoh: 2000"
               class="form-control @error('interval_km') is-invalid @enderror"
               value="{{ old('interval_km', $s?->interval_km) }}">
        @error('interval_km')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="interval_months" class="form-label">Setiap berapa bulan (opsional)</label>
        <input type="number" name="interval_months" id="interval_months" min="1" max="120" placeholder="Contoh: 3"
               class="form-control @error('interval_months') is-invalid @enderror"
               value="{{ old('interval_months', $s?->interval_months) }}">
        @error('interval_months')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="form-text mb-3">Isi salah satu atau keduanya. Kalau keduanya diisi, status mengikuti yang paling mendesak.</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="last_service_km" class="form-label">Kilometer saat servis terakhir</label>
        <input type="number" name="last_service_km" id="last_service_km" min="0"
               class="form-control @error('last_service_km') is-invalid @enderror"
               value="{{ old('last_service_km', $s?->last_service_km) }}" required>
        @error('last_service_km')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="last_service_date" class="form-label">Tanggal servis terakhir</label>
        <input type="date" name="last_service_date" id="last_service_date"
               max="{{ now()->toDateString() }}"
               class="form-control @error('last_service_date') is-invalid @enderror"
               value="{{ old('last_service_date', $s?->last_service_date?->format('Y-m-d')) }}">
        @error('last_service_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>