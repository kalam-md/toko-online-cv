@extends('layouts.main')

@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-shopping-cart text-primary"></i> Keranjang Belanja
                        </h3>
                    </div>

                    <div class="card-body">
                        @if($cartItems->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th width="80">Gambar</th>
                                            <th>Produk</th>
                                            <th width="150">Harga Satuan</th>
                                            <th width="120">Jumlah</th>
                                            <th width="150">Subtotal</th>
                                            <th width="100">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $item)
                                            <tr id="cart-item-{{ $item->id }}">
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
                                                    <br>
                                                    <small class="text-info">
                                                        <i class="fas fa-box"></i> Stok tersedia: {{ $item->product->stock }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <strong class="text-success harga-satuan" data-price="{{ $item->product->price }}">
                                                        {{ $item->formatted_price }}
                                                    </strong>
                                                </td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <button class="btn btn-outline-secondary"
                                                                    type="button"
                                                                    onclick="stepQty({{ $item->id }}, -1)">-</button>
                                                        </div>

                                                        <input type="number"
                                                            class="form-control text-center"
                                                            value="{{ $item->qty }}"
                                                            min="1"
                                                            max="{{ $item->product->stock }}"
                                                            onchange="updateQty({{ $item->id }}, this.value)"
                                                            id="qty-{{ $item->id }}"
                                                            style="max-width: 60px">

                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-secondary"
                                                                    type="button"
                                                                    onclick="stepQty({{ $item->id }}, 1)">+</button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <strong class="text-primary subtotal" id="subtotal-{{ $item->id }}">
                                                        {{ $item->formatted_sub_total }}
                                                    </strong>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-danger btn-sm" 
                                                            onclick="removeItem({{ $item->id }})" 
                                                            title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Cart Summary -->
                            <div class="row mt-4">
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Aksi Keranjang</h5>
                                        </div>
                                        <div class="card-body">
                                            <button class="btn btn-outline-danger" onclick="clearCart()">
                                                <i class="fas fa-trash-alt"></i> Kosongkan Keranjang
                                            </button>
                                            <a href="{{ route('welcome') }}" class="btn btn-outline-primary ml-2">
                                                <i class="fas fa-arrow-left"></i> Lanjut Belanja
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Ringkasan Belanja</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Total Item:</span>
                                                <strong id="total-items">{{ $totalItems }} item</strong>
                                            </div>
                                            <div class="d-flex justify-content-between mb-3">
                                                <span>Total Harga:</span>
                                                <strong class="text-success" id="total-amount">
                                                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                                </strong>
                                            </div>
                                            <hr>
                                            <a href="{{ route('orders.checkout') }}" class="btn btn-success btn-block btn-lg">
                                                <i class="fas fa-credit-card"></i> Checkout
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Keranjang Belanja Kosong</h4>
                                <p class="text-muted mb-4">Anda belum menambahkan produk apapun ke keranjang</p>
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

<script>
let updating = {};

function stepQty(cartId, delta) {
  const $input = $(`#qty-${cartId}`);
  let current = parseInt($input.val(), 10) || 0;
  let max = parseInt($input.attr('max'), 10) || Infinity;

  let newQty = current + delta;
  if (newQty < 1) newQty = 1;
  if (newQty > max) newQty = max;

  if (newQty !== current) {
    updateQty(cartId, newQty);
  }
}

// Update quantity function
function updateQty(cartId, newQty) {
  newQty = parseInt(newQty, 10);
  if (isNaN(newQty) || newQty < 1) return;

  if (updating[cartId]) return; // cegah klik beruntun ngebug
  updating[cartId] = true;

  const $row = $(`#cart-item-${cartId}`);
  const $input = $(`#qty-${cartId}`);

  // disable sementara
  $row.find('button, input').prop('disabled', true);

  $.ajax({
    url: `/cart/${cartId}`,
    method: 'PUT',
    data: {
      qty: newQty,
      _token: '{{ csrf_token() }}'
    },
    success: function(response) {
      // pakai qty dari server jika ada (aman terhadap clamp stok)
      const appliedQty = response?.cart_item?.qty ?? newQty;
      $input.val(appliedQty);

      // update subtotal baris dari response (kalau ada), kalau tidak hitung manual
      if (response?.cart_item?.sub_total != null) {
        $(`#subtotal-${cartId}`).text('Rp ' + numberFormat(response.cart_item.sub_total));
      } else {
        // fallback: hitung manual pakai harga satuan + qty
        const price = parseFloat($row.find('.harga-satuan').data('price'));
        const sub = appliedQty * price;
        $(`#subtotal-${cartId}`).text('Rp ' + numberFormat(sub));
      }

      updateTotals();
    },
    error: function(xhr) {
      alert('Error: ' + (xhr.responseJSON?.message || 'Gagal memperbarui kuantitas'));
    },
    complete: function() {
      // enable lagi
      $row.find('button, input').prop('disabled', false);
      updating[cartId] = false;
    }
  });
}

// Remove item function
function removeItem(cartId) {
    if (!confirm('Yakin ingin menghapus item ini dari keranjang?')) return;
    
    $.ajax({
        url: `/cart/${cartId}`,
        method: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $(`#cart-item-${cartId}`).fadeOut(function() {
                $(this).remove();
                updateTotals();
                
                // Check if cart is empty
                if ($('tbody tr').length === 0) {
                    location.reload();
                }
            });
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseJSON.message);
        }
    });
}

// Clear cart function
function clearCart() {
    if (!confirm('Yakin ingin mengosongkan seluruh keranjang?')) return;
    
    $.ajax({
        url: '{{ route("cart.clear") }}',
        method: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            location.reload();
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseJSON.message);
        }
    });
}

// Update totals
function updateTotals() {
    let totalItems = 0;
    let totalAmount = 0;
    
    $('tbody tr').each(function() {
        let qty = parseInt($(this).find('input[type="number"]').val());
        let price = parseFloat($(this).find('.harga-satuan').data('price'));
        let subtotal = qty * price;

        // update tampilan subtotal baris
        $(this).find('.subtotal').text('Rp ' + numberFormat(subtotal));

        totalItems += qty;
        totalAmount += subtotal;
    });
    
    $('#total-items').text(totalItems + ' item');
    $('#total-amount').text('Rp ' + numberFormat(totalAmount));
}

// Number format helper
function numberFormat(num) {
    return Math.floor(num).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
}
</script>

@endsection