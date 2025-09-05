@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Kategori Baru</h3>
                    </div>

                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       placeholder="Masukkan nama kategori"
                                       required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="form-text text-muted">Slug akan dibuat otomatis dari nama kategori</small>
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="4"
                                          placeholder="Masukkan deskripsi kategori (opsional)">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Kategori
                                    </button>
                                    <a href="{{ route('categories.index') }}" class="btn btn-secondary ml-2">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Informasi</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-info"><i class="fas fa-info-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Tips</span>
                                <span class="info-box-number">Slug otomatis</span>
                            </div>
                        </div>
                        <p class="text-muted small">
                            <i class="fas fa-lightbulb text-warning"></i>
                            Slug akan dibuat secara otomatis dari nama kategori untuk URL yang SEO-friendly.
                        </p>
                        <p class="text-muted small">
                            <i class="fas fa-asterisk text-danger"></i>
                            Field yang bertanda (*) wajib diisi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Live preview slug generation
document.getElementById('name').addEventListener('input', function() {
    let name = this.value;
    let slug = name.toLowerCase()
                  .replace(/[^a-z0-9 -]/g, '') // remove invalid chars
                  .replace(/\s+/g, '-') // collapse whitespace and replace by -
                  .replace(/-+/g, '-'); // collapse dashes
    
    // Show slug preview
    let preview = document.getElementById('slug-preview');
    if (!preview) {
        preview = document.createElement('small');
        preview.id = 'slug-preview';
        preview.className = 'form-text text-info';
        this.parentNode.appendChild(preview);
    }
    preview.innerHTML = slug ? '<i class="fas fa-link"></i> Slug: <code>' + slug + '</code>' : '';
});
</script>

@endsection