<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="service_date" class="form-label">Tanggal servis</label>
        <input id="service_date" name="service_date" type="date" max="{{ now()->toDateString() }}"
               value="{{ old('service_date', isset($serviceHistory) ? $serviceHistory->service_date->toDateString() : '') }}"
               class="form-control @error('service_date') is-invalid @enderror" required>
        @error('service_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="km" class="form-label">Kilometer saat servis</label>
        <input id="km" name="km" type="number" min="0" value="{{ old('km', $serviceHistory->km ?? '') }}"
               class="form-control @error('km') is-invalid @enderror" required>
        @error('km') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="service_type" class="form-label">Jenis servis</label>
        <input id="service_type" name="service_type" value="{{ old('service_type', $serviceHistory->service_type ?? '') }}"
               class="form-control @error('service_type') is-invalid @enderror" required maxlength="255">
        @error('service_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="cost" class="form-label">Biaya (Rp)</label>
        <input id="cost" name="cost" type="number" min="0" value="{{ old('cost', $serviceHistory->cost ?? 0) }}"
               class="form-control @error('cost') is-invalid @enderror" required>
        @error('cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="replaced_parts" class="form-label">Komponen yang diganti <span class="text-muted">(opsional)</span></label>
        <textarea id="replaced_parts" name="replaced_parts" rows="3"
                  class="form-control @error('replaced_parts') is-invalid @enderror">{{ old('replaced_parts', $serviceHistory->replaced_parts ?? '') }}</textarea>
        @error('replaced_parts') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
