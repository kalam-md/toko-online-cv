@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-credit-card text-primary"></i> Checkout
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('orders.process') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <!-- Customer Information -->
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Informasi Pelanggan</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="customer_name">Nama Lengkap <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('customer_name') is-invalid @enderror" 
                                                       id="customer_name" 
                                                       name="customer_name" 
                                                       value="{{ old('customer_name', Auth::user()->name) }}" 
                                                       required>
                                                @error('customer_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="customer_phone">Nomor WhatsApp <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('customer_phone') is-invalid @enderror" 
                                                       id="customer_phone" 
                                                       name="customer_phone" 
                                                       value="{{ old('customer_phone', Auth::user()->whatsapp) }}" 
                                                       placeholder="08xxxxxxxxxx"
                                                       required>
                                                @error('customer_phone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="customer_address">Alamat Lengkap <span class="text-danger">*</span></label>
                                                <textarea class="form-control @error('customer_address') is-invalid @enderror" 
                                                          id="customer_address" 
                                                          name="customer_address" 
                                                          rows="3" 
                                                          placeholder="Masukkan alamat lengkap untuk pengiriman"
                                                          required>{{ old('customer_address') }}</textarea>
                                                @error('customer_address')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="notes">Catatan (Opsional)</label>
                                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                          id="notes" 
                                                          name="notes" 
                                                          rows="2" 
                                                          placeholder="Catatan tambahan untuk pesanan Anda">{{ old('notes') }}</textarea>
                                                @error('notes')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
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
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <tbody>
                                                        @foreach($cartItems as $item)
                                                            <tr>
                                                                <td>
                                                                    <small>
                                                                        <strong>{{ $item->product->name }}</strong><br>
                                                                        {{ $item->qty }} x {{ $item->formatted_price }}
                                                                    </small>
                                                                </td>
                                                                <td class="text-right">
                                                                    <small>{{ $item->formatted_sub_total }}</small>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            <hr>

                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Total Item:</span>
                                                <strong>{{ $totalItems }} item</strong>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Subtotal:</span>
                                                <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>PPN ({{ $taxPercent }}%):</span>
                                                <strong>Rp {{ number_format($taxAmount, 0, ',', '.') }}</strong>
                                            </div>
                                            
                                            <hr>
                                            
                                            <div class="d-flex justify-content-between mb-3">
                                                <span><strong>Total:</strong></span>
                                                <strong class="text-success">Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>
                                            </div>

                                            <button type="submit" class="btn btn-success btn-block btn-lg">
                                                <i class="fas fa-paper-plane"></i> Kirim Pesanan ke WhatsApp
                                            </button>

                                            <div class="mt-3 text-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle"></i> 
                                                    Pesanan akan dikirim ke WhatsApp admin untuk konfirmasi
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection