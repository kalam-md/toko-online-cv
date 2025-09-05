@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Produk Baru</h3>
                    </div>

                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sku">SKU <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('sku') is-invalid @enderror" 
                                               id="sku" 
                                               name="sku" 
                                               value="{{ old('sku') }}"
                                               placeholder="Contoh: PRD-001"
                                               required>
                                        @error('sku')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nama Produk <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               id="name" 
                                               name="name" 
                                               value="{{ old('name') }}"
                                               placeholder="Masukkan nama produk"
                                               required>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <small class="form-text text-muted">Slug akan dibuat otomatis dari nama produk</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id">Kategori <span class="text-danger">*</span></label>
                                        <select class="form-control @error('category_id') is-invalid @enderror" 
                                                id="category_id" 
                                                name="category_id" 
                                                required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image">Gambar Produk <span class="text-danger">*</span></label>
                                        <input type="file" 
                                               class="form-control-file @error('image') is-invalid @enderror" 
                                               id="image" 
                                               name="image" 
                                               accept="image/*"
                                               required>
                                        @error('image')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="4"
                                          placeholder="Masukkan deskripsi produk (opsional)">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="price">Harga <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="number" 
                                                   class="form-control @error('price') is-invalid @enderror" 
                                                   id="price" 
                                                   name="price" 
                                                   value="{{ old('price') }}"
                                                   min="0"
                                                   step="0.01"
                                                   placeholder="0"
                                                   required>
                                            @error('price')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="stock">Stok <span class="text-danger">*</span></label>
                                        <input type="number" 
                                               class="form-control @error('stock') is-invalid @enderror" 
                                               id="stock" 
                                               name="stock" 
                                               value="{{ old('stock') }}"
                                               min="0"
                                               placeholder="0"
                                               required>
                                        @error('stock')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="weight">Berat (kg)</label>
                                        <input type="number" 
                                               class="form-control @error('weight') is-invalid @enderror" 
                                               id="weight" 
                                               name="weight" 
                                               value="{{ old('weight') }}"
                                               min="0"
                                               step="0.01"
                                               placeholder="0.00">
                                        @error('weight')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Produk
                                    </button>
                                    <a href="{{ route('products.index') }}" class="btn btn-secondary ml-2">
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
                        <h3 class="card-title">Preview Gambar</h3>
                    </div>
                    <div class="card-body text-center">
                        <div id="image-preview" class="mb-3">
                            <img id="preview-img" src="{{ asset('images/no-image.png') }}" 
                                 class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                        </div>
                        <small class="text-muted">Gambar akan tampil setelah dipilih</small>
                    </div>
                </div>

                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Informasi</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">
                            <i class="fas fa-info-circle text-info"></i>
                            SKU (Stock Keeping Unit) harus unik untuk setiap produk.
                        </p>
                        <p class="text-muted small">
                            <i class="fas fa-asterisk text-danger"></i>
                            Field yang bertanda (*) wajib diisi.
                        </p>
                        <p class="text-muted small">
                            <i class="fas fa-image text-success"></i>
                            Gunakan gambar dengan resolusi minimal 400x400px untuk hasil terbaik.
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

// Image preview
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// Auto generate SKU based on category and name
document.getElementById('name').addEventListener('input', generateSKU);
document.getElementById('category_id').addEventListener('change', generateSKU);

function generateSKU() {
    const categorySelect = document.getElementById('category_id');
    const nameInput = document.getElementById('name');
    const skuInput = document.getElementById('sku');
    
    if (categorySelect.value && nameInput.value) {
        const categoryText = categorySelect.options[categorySelect.selectedIndex].text;
        const categoryCode = categoryText.substring(0, 3).toUpperCase();
        const nameCode = nameInput.value.substring(0, 3).toUpperCase().replace(/[^A-Z]/g, '');
        const randomNum = Math.floor(Math.random() * 100).toString().padStart(2, '0');
        
        skuInput.value = `${categoryCode}-${nameCode}-${randomNum}`;
    }
}
</script>

@endsection