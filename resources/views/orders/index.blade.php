@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list-alt text-primary"></i> Riwayat Pesanan
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('welcome') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-shopping-bag"></i> Lanjut Belanja
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        @if($orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th width="150">No. Pesanan</th>
                                            <th width="120">Tanggal</th>
                                            <th>Pelanggan</th>
                                            <th width="100">Total Item</th>
                                            <th width="150">Total Harga</th>
                                            <th width="100">Status</th>
                                            <th width="120">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                            <tr>
                                                <td>
                                                    <strong>{{ $order->order_no }}</strong>
                                                </td>
                                                <td>
                                                    <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                                </td>
                                                <td>
                                                    <strong>{{ $order->customer_name }}</strong><br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-phone"></i> {{ $order->customer_phone }}
                                                    </small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-info">{{ $order->total_qty }} item</span>
                                                </td>
                                                <td>
                                                    <strong class="text-success">{{ $order->formatted_total_price }}</strong>
                                                </td>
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
                                                        @default
                                                            <span class="badge badge-light">{{ $order->status }}</span>
                                                    @endswitch
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('orders.show', $order->id) }}" 
                                                           class="btn btn-info btn-sm" 
                                                           title="Lihat Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        
                                                        @if($order->status == 'pending')
                                                            <a href="{{ $order->getWhatsAppUrl() }}" 
                                                               target="_blank" 
                                                               class="btn btn-success btn-sm" 
                                                               title="Kirim ke WhatsApp">
                                                                <i class="fab fa-whatsapp"></i>
                                                            </a>
                                                            
                                                            <form action="{{ route('orders.cancel', $order->id) }}" 
                                                                  method="POST" 
                                                                  style="display: inline;">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit" 
                                                                        class="btn btn-danger btn-sm" 
                                                                        title="Batalkan Pesanan"
                                                                        onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-3">
                                {{ $orders->links() }}
                            </div>

                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-list-alt fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Belum Ada Pesanan</h4>
                                <p class="text-muted mb-4">Anda belum pernah melakukan pemesanan</p>
                                <a href="{{ route('welcome') }}" class="btn btn-primary">
                                    <i class="fas fa-shopping-bag"></i> Mulai Belanja
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection