@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-tag text-info"></i>
                            Produk Kategori: {{ $category->name }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Produk
                            </a>
                            <a href="{{ route('categories.show', $category) }}" class="btn btn-info btn-sm ml-1">
                                <i class="fas fa-info-circle"></i> Detail Kategori
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- Category Info -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <h5><i class="icon fas fa-info"></i> Informasi Kategori</h5>
                                    <strong>Nama:</strong> {{ $category->name }} <br>
                                    @if($category->description)
                                        <strong>Deskripsi:</strong> {{ $category->description }} <br>
                                    @endif
                                    <strong>Total Produk:</strong> {{ $products->total() }} produk
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="50">No</th>
                                        <th width="80">Gambar</th>
                                        <th>SKU</th>
                                        <th>Nama Produk</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                        <th>Dibuat</th>
                                        <th width="180">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($products as $index => $product)
                                        <tr>
                                            <td>{{ $products->firstItem() + $index }}</td>
                                            <td class="text-center">
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                                     class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td><code>{{ $product->sku }}</code></td>
                                            <td>
                                                <strong>{{ $product->name }}</strong>
                                                @if($product->weight)
                                                    <br><small class="text-muted">{{ $product->weight }} kg</small>
                                                @endif
                                            </td>
                                            <td><strong class="text-success">{{ $product->formatted_price }}</strong></td>
                                            <td>
                                                <span class="badge {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $product->stock }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($product->stock > 0)
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-check"></i> Tersedia
                                                    </span>
                                                @else
                                                    <span class="badge badge-danger">
                                                        <i class="fas fa-times"></i> Habis
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ $product->created_at->format('d M Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm" title="Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">
                                                <div class="py-4">
                                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Belum ada produk dalam kategori <strong>{{ $category->name }}</strong></p>
                                                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                                                        <i class="fas fa-plus"></i> Tambah Produk Pertama
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($products->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} 
                                        dari {{ $products->total() }} data
                                    </small>
                                </div>
                                <div>
                                    {{ $products->appends(request()->query())->links() }}
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Semua Produk
                                </a>
                                <a href="{{ route('categories.index') }}" class="btn btn-info ml-2">
                                    <i class="fas fa-tags"></i> Semua Kategori
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                <small class="text-muted">
                                    Kategori: <strong>{{ $category->name }}</strong>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection