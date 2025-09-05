<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CV CENTRALINDO POWER - Solusi Kebutuhan Industri Terpercaya</title>
  <meta name="description" content="CV Centralindo Power menyediakan solusi terbaik untuk kebutuhan industri Anda dengan produk berkualitas tinggi dan layanan profesional.">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('templates/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('templates/dist/css/adminlte.min.css') }}">
  
  <style>
    .hero-section {
      background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
      color: white;
      padding: 100px 0;
    }
    .product-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .navbar-custom {
      background: white !important;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .section-padding {
      padding: 80px 0;
    }
    .contact-section {
      background: #f8f9fa;
    }
    .btn-cart {
      transition: all 0.3s ease;
    }
    .btn-cart:hover {
      transform: scale(1.05);
    }
    .product-image {
      height: 200px;
      object-fit: cover;
    }
    .fixed-top {
      transition: all 0.3s ease;
    }
    .navbar-scrolled {
      background: rgba(255,255,255,0.95) !important;
      backdrop-filter: blur(10px);
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-custom" id="mainNav">
  <div class="container">
    <a class="navbar-brand font-weight-bold text-primary" href="#beranda">
      <i class="fas fa-bolt"></i> <strong>CV CENTRALINDO</strong>POWER
    </a>
    
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
            <a class="nav-link" href="#beranda">Beranda</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#tentang">Tentang Kami</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#produk">Produk</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#kontak">Kontak</a>
            </li>
            
            @auth
            <!-- Jika sudah login -->
            <li class="nav-item ml-2 d-flex align-items-center">
            <a class="btn btn-primary btn-sm" href="/dashboard">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            </li>
            @else
            <!-- Jika belum login -->
            <li class="nav-item ml-2 d-flex align-items-center">
            <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            </li>
            <li class="nav-item ml-1 d-flex align-items-center">
            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">
                <i class="fas fa-user-plus"></i> Daftar
            </a>
            </li>
            @endauth
        </ul>
        </div>
  </div>
</nav>

<!-- Hero Section -->
<section id="beranda" class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h1 class="display-4 font-weight-bold mb-4">
          Solusi Kebutuhan Industri Terpercaya
        </h1>
        <p class="lead mb-4">
          CV Centralindo Power hadir untuk memenuhi kebutuhan industri Anda dengan produk berkualitas tinggi, 
          layanan profesional, dan harga yang kompetitif.
        </p>
        <div class="mb-4">
          <a href="#produk" class="btn btn-light btn-lg mr-3">
            <i class="fas fa-shopping-bag"></i> Lihat Produk
          </a>
          <a href="#kontak" class="btn btn-outline-light btn-lg">
            <i class="fas fa-phone"></i> Hubungi Kami
          </a>
        </div>
      </div>
      <div class="col-lg-6 text-center">
        <div class="hero-stats">
          <div class="row">
            <div class="col-4">
              <div class="bg-white bg-opacity-10 rounded p-3 mb-3">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h4>1000+</h4>
                <small>Klien Puas</small>
              </div>
            </div>
            <div class="col-4">
              <div class="bg-white bg-opacity-10 rounded p-3 mb-3">
                <i class="fas fa-box fa-2x mb-2"></i>
                <h4>{{ $totalProducts }}+</h4>
                <small>Produk</small>
              </div>
            </div>
            <div class="col-4">
              <div class="bg-white bg-opacity-10 rounded p-3 mb-3">
                <i class="fas fa-award fa-2x mb-2"></i>
                <h4>10+</h4>
                <small>Tahun Pengalaman</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Tentang Kami Section -->
<section id="tentang" class="section-padding">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 mb-5">
        <h2 class="font-weight-bold mb-4">Tentang CV Centralindo Power</h2>
        <p class="text-muted mb-4">
          Didirikan dengan visi untuk menjadi partner terpercaya dalam memenuhi kebutuhan industri, 
          CV Centralindo Power telah melayani berbagai sektor industri selama lebih dari 10 tahun.
        </p>
        <p class="text-muted mb-4">
          Kami mengutamakan kualitas produk, pelayanan yang prima, dan kepuasan pelanggan sebagai 
          fondasi utama dalam menjalankan bisnis.
        </p>
        
        <div class="row">
          <div class="col-sm-6 mb-3">
            <div class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success fa-lg mr-3"></i>
              <span>Produk Berkualitas Tinggi</span>
            </div>
          </div>
          <div class="col-sm-6 mb-3">
            <div class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success fa-lg mr-3"></i>
              <span>Layanan Profesional</span>
            </div>
          </div>
          <div class="col-sm-6 mb-3">
            <div class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success fa-lg mr-3"></i>
              <span>Harga Kompetitif</span>
            </div>
          </div>
          <div class="col-sm-6 mb-3">
            <div class="d-flex align-items-center">
              <i class="fas fa-check-circle text-success fa-lg mr-3"></i>
              <span>Pengalaman 10+ Tahun</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row">
          <div class="col-6 mb-4">
            <div class="card border-0 shadow">
              <div class="card-body text-center">
                <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                <h5>Kepercayaan</h5>
                <p class="small text-muted">Partner terpercaya untuk kebutuhan industri Anda</p>
              </div>
            </div>
          </div>
          <div class="col-6 mb-4">
            <div class="card border-0 shadow">
              <div class="card-body text-center">
                <i class="fas fa-medal fa-3x text-warning mb-3"></i>
                <h5>Kualitas</h5>
                <p class="small text-muted">Produk berkualitas tinggi dengan standar internasional</p>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="card border-0 shadow">
              <div class="card-body text-center">
                <i class="fas fa-shipping-fast fa-3x text-success mb-3"></i>
                <h5>Pengiriman</h5>
                <p class="small text-muted">Pengiriman cepat ke seluruh Indonesia</p>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="card border-0 shadow">
              <div class="card-body text-center">
                <i class="fas fa-headset fa-3x text-info mb-3"></i>
                <h5>Support</h5>
                <p class="small text-muted">Dukungan pelanggan 24/7</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Produk Section -->
<section id="produk" class="section-padding bg-light">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-8 mx-auto text-center">
        <h2 class="font-weight-bold mb-3">Produk Unggulan Kami</h2>
        <p class="text-muted">
          Kami menyediakan berbagai produk berkualitas tinggi untuk memenuhi kebutuhan industri Anda
        </p>
      </div>
    </div>

    <!-- Filter Categories -->
    <div class="row mb-4">
      <div class="col-12 text-center">
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-outline-primary active" data-filter="all">Semua Produk</button>
          @foreach($categories as $category)
            <button type="button" class="btn btn-outline-primary" data-filter="category-{{ $category->id }}">{{ $category->name }}</button>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Products Grid -->
    <div class="row" id="products-grid">
      @forelse($products as $product)
        <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="category-{{ $product->category_id }}">
          <div class="card product-card border-0 shadow h-100">
            <div class="position-relative">
              <img src="{{ $product->image_url }}" class="card-img-top product-image" alt="{{ $product->name }}">
              @if($product->stock <= 0)
                <span class="badge badge-danger position-absolute" style="top: 10px; right: 10px;">Stok Habis</span>
              @else
                <span class="badge badge-success position-absolute" style="top: 10px; right: 10px;">Tersedia</span>
              @endif
            </div>
            <div class="card-body d-flex flex-column">
              <div class="mb-2">
                <span class="badge badge-info">{{ $product->category->name }}</span>
                <small class="text-muted ml-2">SKU: {{ $product->sku }}</small>
              </div>
              <h5 class="card-title">{{ $product->name }}</h5>
              <p class="card-text text-muted small flex-grow-1">
                {{ Str::limit($product->description, 80) ?: 'Deskripsi produk tidak tersedia.' }}
              </p>
              <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div>
                    <h4 class="text-primary font-weight-bold mb-0">{{ $product->formatted_price }}</h4>
                    @if($product->weight)
                      <small class="text-muted">Berat: {{ $product->weight }} kg</small>
                    @endif
                  </div>
                  <small class="text-muted">Stok: {{ $product->stock }}</small>
                </div>
                @auth
                  @if($product->stock > 0)
                    <button class="btn btn-primary btn-block btn-cart" 
                            onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})">
                      <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                    </button>
                  @else
                    <button class="btn btn-secondary btn-block" disabled>
                      <i class="fas fa-times"></i> Stok Habis
                    </button>
                  @endif
                @else
                  <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login untuk Beli
                  </a>
                @endauth
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center">
          <div class="py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">Belum ada produk tersedia</h4>
            <p class="text-muted">Produk akan segera hadir. Pantau terus halaman ini!</p>
          </div>
        </div>
      @endforelse
    </div>

    @if($products->count() > 0)
      <div class="text-center mt-4">
        <p class="text-muted">Menampilkan {{ $products->count() }} dari {{ $totalProducts }} produk</p>
      </div>
    @endif
  </div>
</section>

<!-- Kontak Section -->
<section id="kontak" class="section-padding contact-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-8 mx-auto text-center">
        <h2 class="font-weight-bold mb-3">Hubungi Kami</h2>
        <p class="text-muted">
          Siap membantu Anda! Hubungi tim kami untuk konsultasi dan informasi lebih lanjut
        </p>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow h-100">
          <div class="card-body text-center">
            <i class="fas fa-map-marker-alt fa-3x text-primary mb-3"></i>
            <h5>Alamat</h5>
            <p class="text-muted">
              Jl. Raya Padalarang No. 123<br>
              Padalarang, Bandung Barat<br>
              Jawa Barat 40553
            </p>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow h-100">
          <div class="card-body text-center">
            <i class="fas fa-phone fa-3x text-success mb-3"></i>
            <h5>Telepon</h5>
            <p class="text-muted">
              <a href="tel:+622291234567" class="text-decoration-none">+62 22 9123 4567</a><br>
              <a href="https://wa.me/6281234567890" class="text-decoration-none text-success" target="_blank">
                <i class="fab fa-whatsapp"></i> +62 812-3456-7890
              </a>
            </p>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow h-100">
          <div class="card-body text-center">
            <i class="fas fa-envelope fa-3x text-info mb-3"></i>
            <h5>Email</h5>
            <p class="text-muted">
              <a href="mailto:info@centralindopower.com" class="text-decoration-none">info@centralindopower.com</a><br>
              <a href="mailto:sales@centralindopower.com" class="text-decoration-none">sales@centralindopower.com</a>
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow">
          <div class="card-body">
            <h5 class="card-title text-center mb-4">Jam Operasional</h5>
            <div class="row">
              <div class="col-sm-6">
                <ul class="list-unstyled">
                  <li class="mb-2"><i class="fas fa-clock text-primary mr-2"></i><strong>Senin - Jumat:</strong> 08:00 - 17:00</li>
                  <li class="mb-2"><i class="fas fa-clock text-primary mr-2"></i><strong>Sabtu:</strong> 08:00 - 15:00</li>
                </ul>
              </div>
              <div class="col-sm-6">
                <ul class="list-unstyled">
                  <li class="mb-2"><i class="fas fa-clock text-muted mr-2"></i><strong>Minggu:</strong> Tutup</li>
                  <li class="mb-2"><i class="fas fa-headset text-success mr-2"></i><strong>WhatsApp:</strong> 24 Jam</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <p class="mb-0">&copy; {{ date('Y') }} CV Centralindo Power. All rights reserved.</p>
      </div>
      <div class="col-md-6 text-md-right">
        <div class="social-links">
          <a href="#" class="text-white mr-3"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-white mr-3"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-white mr-3"><i class="fab fa-linkedin"></i></a>
          <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Success Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" role="dialog" aria-labelledby="cartModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cartModalLabel">
          <i class="fas fa-check-circle text-success"></i> Berhasil!
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <i class="fas fa-shopping-cart fa-3x text-success mb-3"></i>
        <h5 id="modal-product-name">Produk</h5>
        <p class="text-muted">telah ditambahkan ke keranjang belanja Anda!</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Lanjut Belanja</button>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Lihat Keranjang</a>
      </div>
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="{{ asset('templates/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('templates/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('templates/dist/js/adminlte.min.js') }}"></script>

<script>
// Smooth scrolling for navigation links
$(document).ready(function() {
  // Smooth scroll
  $('a[href^="#"]').on('click', function(event) {
    var target = $(this.getAttribute('href'));
    if (target.length) {
      event.preventDefault();
      $('html, body').stop().animate({
        scrollTop: target.offset().top - 70
      }, 1000);
    }
  });

  // Navbar scroll effect
  $(window).scroll(function() {
    if ($(document).scrollTop() > 50) {
      $('#mainNav').addClass('navbar-scrolled');
    } else {
      $('#mainNav').removeClass('navbar-scrolled');
    }
  });

  // Product filter
  $('.btn-group button').click(function() {
    $('.btn-group button').removeClass('active');
    $(this).addClass('active');
    
    var filter = $(this).data('filter');
    
    if (filter === 'all') {
      $('.product-item').fadeIn();
    } else {
      $('.product-item').hide();
      $('.product-item[data-category="' + filter + '"]').fadeIn();
    }
  });
});

// Add to Cart Function
function addToCart(productId, productName, productPrice) {
  @auth
    $.ajax({
      url: '{{ route("cart.add") }}',
      method: 'POST',
      data: {
        product_id: productId,
        qty: 1,
        _token: '{{ csrf_token() }}'
      },
      success: function(response) {
        $('#modal-product-name').text(productName);
        $('#cartModal').modal('show');
      },
      error: function(xhr) {
        alert('Terjadi kesalahan: ' + xhr.responseJSON.message);
      }
    });
  @else
    window.location.href = '{{ route("login") }}';
  @endauth
}
</script>

</body>
</html>