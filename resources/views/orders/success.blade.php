@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header text-center bg-success text-white">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-check-circle"></i> Pesanan Berhasil Dibuat!
                        </h3>
                    </div>

                    <div class="card-body text-center">
                        <div class="mb-4">
                            <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                            <h4>Terima kasih atas pesanan Anda!</h4>
                            <p class="text-muted">
                                Pesanan Anda dengan nomor <strong>{{ $order->order_no }}</strong> 
                                telah berhasil dibuat dan siap dikirim ke WhatsApp admin.
                            </p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <span class="info-box-icon bg-info">
                                        <i class="fas fa-shopping-cart"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Item</span>
                                        <span class="info-box-number">{{ $order->total_qty }} item</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <span class="info-box-icon bg-success">
                                        <i class="fas fa-money-bill"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Bayar</span>
                                        <span class="info-box-number">{{ $order->formatted_total_price }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h5><i class="icon fas fa-info"></i> Langkah Selanjutnya:</h5>
                            <ol class="text-left mb-0">
                                <li>Klik tombol "Kirim ke WhatsApp" di bawah ini</li>
                                <li>Anda akan diarahkan ke WhatsApp dengan pesan yang sudah disiapkan</li>
                                <li>Kirim pesan tersebut ke admin</li>
                                <li>Admin akan mengonfirmasi pesanan dan memberikan detail pembayaran</li>
                                <li>Setelah pembayaran dikonfirmasi, pesanan akan diproses</li>
                            </ol>
                        </div>

                        <div class="mb-4">
                            <a href="{{ $whatsappUrl }}" 
                               target="_blank" 
                               class="btn btn-success btn-lg mr-3">
                                <i class="fab fa-whatsapp"></i> Kirim ke WhatsApp
                            </a>
                            
                            <a href="{{ route('orders.show', $order->id) }}" 
                               class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-eye"></i> Lihat Detail Pesanan
                            </a>
                        </div>

                        <div class="text-center">
                            <a href="{{ route('welcome') }}" class="btn btn-link">
                                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                            </a>
                            <span class="mx-2">|</span>
                            <a href="{{ route('orders.index') }}" class="btn btn-link">
                                <i class="fas fa-list"></i> Lihat Riwayat Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto redirect to WhatsApp after 3 seconds (optional)
// setTimeout(function() {
//     window.open('{{ $whatsappUrl }}', '_blank');
// }, 3000);
</script>

@endsection