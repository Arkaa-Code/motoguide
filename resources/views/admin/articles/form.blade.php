<div class="mb-3">
    <label class="form-label" for="title">Judul artikel</label>
    <input class="form-control @error('title') is-invalid @enderror" id="title" name="title"
           value="{{ old('title', $article->title ?? '') }}" required maxlength="255">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label" for="category_id">Kategori</label>
    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) old('category_id', $article->category_id ?? '') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-4">
    <label class="form-label" for="content">Isi artikel</label>
    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content"
              rows="16" required>{{ old('content', $article->content ?? '') }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="d-flex gap-2">
    <button class="btn btn-mg" type="submit">{{ $submitLabel }}</button>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
