@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Detail Produk: {{ $product->name }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <img src="{{ $product->image_url }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid rounded shadow"
                                     style="max-width: 100%; max-height: 300px;">
                            </div>
                            <div class="col-md-8">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>ID Produk:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <span class="badge badge-primary">#{{ $product->id }}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>SKU:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <code class="bg-light p-2 rounded">{{ $product->sku }}</code>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>Nama Produk:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <h4 class="text-primary">{{ $product->name }}</h4>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>Kategori:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <span class="badge badge-info badge-lg">
                                            <i class="fas fa-tag"></i> {{ $product->category->name }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>Harga:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <h3 class="text-success">{{ $product->formatted_price }}</h3>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>Stok:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <span class="badge {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }} badge-lg">
                                            {{ $product->stock }} unit
                                        </span>
                                        @if($product->stock > 0)
                                            <small class="text-success ml-2">
                                                <i class="fas fa-check-circle"></i> Tersedia
                                            </small>
                                        @else
                                            <small class="text-danger ml-2">
                                                <i class="fas fa-times-circle"></i> Stok Habis
                                            </small>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($product->weight)
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>Berat:</strong>
                                    </div>
                                    <div class="col-md-9">
                                        <span class="badge badge-secondary">{{ $product->weight }} kg</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-2">
                                <strong>Slug:</strong>
                            </div>
                            <div class="col-md-10">
                                <code class="bg-light p-2 rounded">{{ $product->slug }}</code>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-2">
                                <strong>Deskripsi:</strong>
                            </div>
                            <div class="col-md-10">
                                @if($product->description)
                                    <div class="bg-light p-3 rounded">
                                        {!! nl2br(e($product->description)) !!}
                                    </div>
                                @else
                                    <span class="text-muted font-italic">Tidak ada deskripsi</span>
                                @endif
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Dibuat:</strong>
                                    </div>
                                    <div class="col-md-8">
                                        <i class="fas fa-calendar text-muted"></i>
                                        {{ $product->created_at->format('d F Y H:i') }}
                                        <small class="text-muted">({{ $product->created_at->diffForHumans() }})</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Diupdate:</strong>
                                    </div>
                                    <div class="col-md-8">
                                        <i class="fas fa-clock text-muted"></i>
                                        {{ $product->updated_at->format('d F Y H:i') }}
                                        <small class="text-muted">({{ $product->updated_at->diffForHumans() }})</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="btn-group" role="group">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                            </a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Produk
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Hapus Produk
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Statistik Produk</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <span class="info-box-icon {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                <i class="fas {{ $product->stock > 0 ? 'fa-check' : 'fa-times' }}"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Status Stok</span>
                                <span class="info-box-number">{{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}</span>
                                <span class="info-box-more">{{ $product->stock }} unit tersisa</span>
                            </div>
                        </div>
                        
                        <div class="info-box">
                            <span class="info-box-icon bg-info">
                                <i class="fas fa-money-bill-wave"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Nilai Stok</span>
                                <span class="info-box-number">{{ 'Rp ' . number_format($product->price * $product->stock, 0, ',', '.') }}</span>
                                <span class="info-box-more">total nilai inventory</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Kategori</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <strong>Kategori:</strong>
                            </div>
                            <div class="col-6">
                                {{ $product->category->name }}
                            </div>
                        </div>
                        @if($product->category->description)
                        <div class="row mt-2">
                            <div class="col-12">
                                <small class="text-muted">{{ $product->category->description }}</small>
                            </div>
                        </div>
                        @endif
                        <div class="mt-3">
                            <a href="{{ route('products.by-category', $product->category) }}" class="btn btn-info btn-sm btn-block">
                                <i class="fas fa-eye"></i> Lihat Produk Kategori Ini
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Aksi Cepat</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('products.create') }}" class="btn btn-primary btn-block mb-2">
                                <i class="fas fa-plus"></i> Tambah Produk Baru
                            </a>
                            <a href="{{ route('products.by-category', $product->category) }}" class="btn btn-info btn-block mb-2">
                                <i class="fas fa-list"></i> Produk Kategori Ini
                            </a>
                            <a href="{{ route('categories.show', $product->category) }}" class="btn btn-secondary btn-block mb-2">
                                <i class="fas fa-tag"></i> Detail Kategori
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-success btn-block">
                                <i class="fas fa-box"></i> Semua Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection