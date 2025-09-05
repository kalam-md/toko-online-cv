@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-file-alt text-primary"></i> Detail Pesanan {{ $order->order_no }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <!-- Order Information -->
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Informasi Pesanan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td><strong>No. Pesanan:</strong></td>
                                                        <td>{{ $order->order_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Tanggal Pesanan:</strong></td>
                                                        <td>{{ $order->created_at->format('d F Y, H:i') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Status:</strong></td>
                                                        <td>
                                                            @switch($order->status)
                                                                @case('pending')
                                                                    <span class="badge badge-warning">
                                                                        <i class="fas fa-clock"></i> Pending
                                                                    </span>
                                                                    @break
                                                                @case('confirmed')
                                                                    <span class="badge badge-info">
                                                                        <i class="fas fa-check"></i> Dikonfirmasi
                                                                    </span>
                                                                    @break
                                                                @case('processing')
                                                                    <span class="badge badge-primary">
                                                                        <i class="fas fa-cog"></i> Diproses
                                                                    </span>
                                                                    @break
                                                                @case('shipped')
                                                                    <span class="badge badge-secondary">
                                                                        <i class="fas fa-truck"></i> Dikirim
                                                                    </span>
                                                                    @break
                                                                @case('delivered')
                                                                    <span class="badge badge-success">
                                                                        <i class="fas fa-check-double"></i> Selesai
                                                                    </span>
                                                                    @break
                                                                @case('cancelled')
                                                                    <span class="badge badge-danger">
                                                                        <i class="fas fa-times"></i> Dibatalkan
                                                                    </span>
                                                                    @break
                                                            @endswitch
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td><strong>Nama Pelanggan:</strong></td>
                                                        <td>{{ $order->customer_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>No. WhatsApp:</strong></td>
                                                        <td>{{ $order->customer_phone }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Alamat:</strong></td>
                                                        <td>{{ $order->customer_address }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                        @if($order->notes)
                                            <div class="alert alert-info">
                                                <h6><i class="icon fas fa-info"></i> Catatan:</h6>
                                                {{ $order->notes }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Daftar Produk</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th width="80">Gambar</th>
                                                        <th>Produk</th>
                                                        <th width="120">Harga Satuan</th>
                                                        <th width="80">Jumlah</th>
                                                        <th width="150">Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($order->orderItems as $item)
                                                        <tr>
                                                            <td class="text-center">
                                                                <img src="{{ $item->product->image_url }}" 
                                                                     alt="{{ $item->product->name }}" 
                                                                     class="img-thumbnail" 
                                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                                            </td>
                                                            <td>
                                                                <strong>{{ $item->product->name }}</strong>
                                                                <br>
                                                                <small class="text-muted">
                                                                    <i class="fas fa-tag"></i> {{ $item->product->category->name }}
                                                                </small>
                                                                <br>
                                                                <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                                            </td>
                                                            <td>
                                                                <strong class="text-success">{{ $item->formatted_price }}</strong>
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="badge badge-primary">{{ $item->qty }}</span>
                                                            </td>
                                                            <td>
                                                                <strong class="text-primary">{{ $item->formatted_subtotal }}</strong>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Summary -->
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Ringkasan Pesanan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Total Item:</span>
                                            <strong>{{ $order->total_qty }} item</strong>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Subtotal:</span>
                                            <strong>{{ $order->formatted_subtotal }}</strong>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>PPN ({{ $order->tax_percent }}%):</span>
                                            <strong>{{ $order->formatted_tax_amount }}</strong>
                                        </div>
                                        
                                        <hr>
                                        
                                        <div class="d-flex justify-content-between mb-3">
                                            <span><strong>Total:</strong></span>
                                            <strong class="text-success">{{ $order->formatted_total_price }}</strong>
                                        </div>

                                        @if($order->status == 'pending')
                                            <a href="{{ $order->getWhatsAppUrl() }}" 
                                               target="_blank" 
                                               class="btn btn-success btn-block mb-2">
                                                <i class="fab fa-whatsapp"></i> Kirim ke WhatsApp
                                            </a>
                                            
                                            <form action="{{ route('orders.cancel', $order->id) }}" 
                                                  method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" 
                                                        class="btn btn-danger btn-block"
                                                        onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                    <i class="fas fa-times"></i> Batalkan Pesanan
                                                </button>
                                            </form>
                                        @elseif($order->status == 'cancelled')
                                            <div class="alert alert-danger text-center">
                                                <i class="fas fa-times-circle"></i><br>
                                                <strong>Pesanan Dibatalkan</strong>
                                            </div>
                                        @elseif($order->status == 'delivered')
                                            <div class="alert alert-success text-center">
                                                <i class="fas fa-check-circle"></i><br>
                                                <strong>Pesanan Selesai</strong>
                                            </div>
                                        @else
                                            <div class="alert alert-info text-center">
                                                <i class="fas fa-info-circle"></i><br>
                                                <strong>Pesanan Sedang Diproses</strong>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Aksi</h5>
                                    </div>
                                    <div class="card-body">
                                        <a href="{{ route('orders.index') }}" class="btn btn-outline-primary btn-block mb-2">
                                            <i class="fas fa-list"></i> Lihat Semua Pesanan
                                        </a>
                                        
                                        <a href="{{ route('welcome') }}" class="btn btn-outline-success btn-block">
                                            <i class="fas fa-shopping-bag"></i> Lanjut Belanja
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection