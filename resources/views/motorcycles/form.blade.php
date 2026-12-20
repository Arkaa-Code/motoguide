<div class="row g-3">
    @if (auth()->user()->isAdmin())
        <div class="col-12">
            <label for="user_id" class="form-label">Pemilik motor</label>
            <select id="user_id" name="user_id"
                    class="form-select @error('user_id') is-invalid @enderror" required>
                <option value="">-- Pilih pengguna --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                            @selected(old('user_id', $motorcycle->user_id ?? '') == $user->id)>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endif
    <div class="col-12 col-md-6">
        <label for="brand" class="form-label">Merek</label>
        <input id="brand" name="brand" value="{{ old('brand', $motorcycle->brand ?? '') }}"
               class="form-control @error('brand') is-invalid @enderror" required maxlength="255">
        @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="model" class="form-label">Model</label>
        <input id="model" name="model" value="{{ old('model', $motorcycle->model ?? '') }}"
               class="form-control @error('model') is-invalid @enderror" required maxlength="255">
        @error('model') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="year" class="form-label">Tahun</label>
        <input id="year" name="year" type="number" min="1900" max="{{ date('Y') + 1 }}"
               value="{{ old('year', $motorcycle->year ?? '') }}"
               class="form-control @error('year') is-invalid @enderror" required>
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="license_plate" class="form-label">Nomor polisi <span class="text-muted">(opsional)</span></label>
        <input id="license_plate" name="license_plate"
               value="{{ old('license_plate', $motorcycle->license_plate ?? '') }}"
               class="form-control @error('license_plate') is-invalid @enderror" maxlength="255">
        @error('license_plate') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="current_km" class="form-label">Kilometer saat ini</label>
        <input id="current_km" name="current_km" type="number" min="0"
               value="{{ old('current_km', $motorcycle->current_km ?? 0) }}"
               class="form-control @error('current_km') is-invalid @enderror" required>
        @error('current_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
