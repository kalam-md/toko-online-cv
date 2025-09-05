@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Detail Kategori: {{ $category->name }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <strong>ID Kategori:</strong>
                            </div>
                            <div class="col-md-9">
                                <span class="badge badge-primary">#{{ $category->id }}</span>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Nama Kategori:</strong>
                            </div>
                            <div class="col-md-9">
                                <h4 class="text-primary">{{ $category->name }}</h4>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Slug:</strong>
                            </div>
                            <div class="col-md-9">
                                <code class="bg-light p-2 rounded">{{ $category->slug }}</code>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Deskripsi:</strong>
                            </div>
                            <div class="col-md-9">
                                @if($category->description)
                                    <div class="bg-light p-3 rounded">
                                        {{ $category->description }}
                                    </div>
                                @else
                                    <span class="text-muted font-italic">Tidak ada deskripsi</span>
                                @endif
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Tanggal Dibuat:</strong>
                            </div>
                            <div class="col-md-9">
                                <i class="fas fa-calendar text-muted"></i>
                                {{ $category->created_at->format('d F Y') }}
                                <small class="text-muted">({{ $category->created_at->diffForHumans() }})</small>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Terakhir Diupdate:</strong>
                            </div>
                            <div class="col-md-9">
                                <i class="fas fa-clock text-muted"></i>
                                {{ $category->updated_at->format('d F Y H:i') }}
                                <small class="text-muted">({{ $category->updated_at->diffForHumans() }})</small>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="btn-group" role="group">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                            </a>
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Kategori
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Hapus Kategori
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Statistik</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <span class="info-box-icon bg-success">
                                <i class="fas fa-box"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Produk</span>
                                <span class="info-box-number">{{ $category->products_count }}</span>
                                <span class="info-box-more">produk dalam kategori ini</span>
                            </div>
                        </div>

                        @if($category->products_count > 0)
                        <div class="info-box">
                            <span class="info-box-icon bg-info">
                                <i class="fas fa-chart-bar"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Produk Tersedia</span>
                                <span class="info-box-number">{{ $category->products()->inStock()->count() }}</span>
                                <span class="info-box-more">dari {{ $category->products_count }} produk</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Aksi Cepat</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-block mb-2">
                                <i class="fas fa-plus"></i> Tambah Kategori Baru
                            </a>
                            <a href="{{ route('products.by-category', $category) }}" class="btn btn-success btn-block mb-2">
                                <i class="fas fa-box"></i> Lihat Produk ({{ $category->products_count }})
                            </a>
                            @if($category->products_count > 0)
                            <a href="{{ route('products.create') }}?category={{ $category->id }}" class="btn btn-info btn-block mb-2">
                                <i class="fas fa-plus-circle"></i> Tambah Produk ke Kategori
                            </a>
                            @endif
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-block">
                                <i class="fas fa-list"></i> Semua Kategori
                            </a>
                        </div>
                    </div>
                </div>

                @if($category->products_count > 0)
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Produk Terbaru</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach($category->products()->latest()->limit(5)->get() as $product)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $product->image_url }}" 
                                         alt="{{ $product->name }}" 
                                         class="rounded mr-2" 
                                         style="width: 30px; height: 30px; object-fit: cover;">
                                    <div>
                                        <small class="font-weight-bold">{{ Str::limit($product->name, 20) }}</small>
                                        <br>
                                        <small class="text-muted">{{ $product->formatted_price }}</small>
                                    </div>
                                </div>
                                <span class="badge {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }} badge-pill">
                                    {{ $product->stock }}
                                </span>
                            </li>
                            @endforeach
                        </ul>
                        @if($category->products_count > 5)
                        <div class="card-footer text-center">
                            <a href="{{ route('products.by-category', $category) }}" class="btn btn-sm btn-outline-primary">
                                Lihat {{ $category->products_count - 5 }} produk lainnya
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection