@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Edit Kategori: {{ $category->name }}</h3>
                    </div>

                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $category->name) }}"
                                       placeholder="Masukkan nama kategori"
                                       required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="form-text text-muted">Slug saat ini: <code>{{ $category->slug }}</code></small>
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="4"
                                          placeholder="Masukkan deskripsi kategori (opsional)">{{ old('description', $category->description) }}</textarea>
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
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save"></i> Update Kategori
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
                        <h3 class="card-title">Informasi Kategori</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <th>ID</th>
                                <td>{{ $category->id }}</td>
                            </tr>
                            <tr>
                                <th>Slug</th>
                                <td><code>{{ $category->slug }}</code></td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $category->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diupdate</th>
                                <td>{{ $category->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Peringatan</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">
                            <i class="fas fa-exclamation-triangle text-warning"></i>
                            Mengubah nama kategori akan memperbarui slug secara otomatis. Pastikan tidak ada link eksternal yang menggunakan slug lama.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Live preview slug generation for edit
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
    preview.innerHTML = slug ? '<i class="fas fa-link"></i> Slug baru: <code>' + slug + '</code>' : '';
});
</script>

@endsection