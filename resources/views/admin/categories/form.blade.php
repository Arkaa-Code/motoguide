<div class="mb-4">
    <label class="form-label" for="name">Nama kategori</label>
    <input class="form-control @error('name') is-invalid @enderror" id="name" name="name"
           value="{{ old('name', $category->name ?? '') }}" required maxlength="255">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="d-flex gap-2">
    <button class="btn btn-mg" type="submit">{{ $submitLabel }}</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
