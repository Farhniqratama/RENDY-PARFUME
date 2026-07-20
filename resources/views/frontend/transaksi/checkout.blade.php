@extends('frontend.layouts.default')
@section('title', __( 'Checkout' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Checkout</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ URL::to('cart') }}">Cart</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- checkout area start -->
<div class="check-out-section pt-80 pb-80">
    <div class="container">
        <form action="{{ URL::to('do-checkout') }}" id="checkout-form" method="post">
            @csrf
            <input type="hidden" name="pelanggan_id" value="{{ $detailData->id }}">
            <div class="row">
                <div class="col-lg-7">
                    <div class="billing-info-wrap">
                        <h3 class="title">Detail Pengiriman</h3>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="billing-info mb-20px">
                                    <label>Nama Lengkap <abbr class="required text-danger" title="required">*</abbr></label>
                                    <input type="text" name="nama_lengkap" value="{{ $detailData->nama }}" required />
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="billing-info mb-20px">
                                    <label>No Telepon <abbr class="required text-danger" title="required">*</abbr></label>
                                    <input type="tel" name="no_telp" value="{{ $detailData->no_telp }}" required />
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="billing-select mb-20px">
                                    <label>Provinsi <abbr class="required text-danger" title="required">*</abbr></label>
                                    <select name="provinsi_id" id="provinsi_id" class="form-select mb-3" required>
                                        <option value="">-- Pilih Provinsi --</option>
                                        @foreach($provinsi as $kp => $vp)
                                        <option value="{{ $vp->id }}" @if(!empty($alamat)) @if($alamat->provinsi_id == $vp->id) selected @endif @endif>{{ $vp->province_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="billing-select mb-20px">
                                    <label>Kota <abbr class="required text-danger" title="required">*</abbr></label>
                                    <select id="city" name="kota_id" class="form-select mb-3" required>
                                        <option value="">-- Pilih Kota --</option>
                                        @if(!empty($alamat))
                                        @foreach($kota as $kp => $vp)
                                        <option value="{{ $vp->id }}" @if(!empty($alamat)) @if($alamat->kota_id == $vp->id) selected @endif @endif>{{ $vp->city_name }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="billing-info mb-20px">
                                    <label>Alamat Lengkap <abbr class="required text-danger" title="required">*</abbr></label>
                                    <input class="billing-address mb-3" type="text" name="alamat_lengkap" value="@if(!empty($alamat)) {{ $alamat->alamat_lengkap }} @endif" placeholder="Contoh: Jl. Sudirman No. 123" required />
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="billing-info mb-20px">
                                    <label>Kode Pos <abbr class="required text-danger" title="required">*</abbr></label>
                                    <input type="text" name="kode_pos" value="@if(!empty($alamat)) {{ $alamat->kode_pos }} @endif" required />
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="billing-select mb-20px">
                                    <label>Kurir <abbr class="required text-danger" title="required">*</abbr></label>
                                    <select name="kurir" id="kurir" class="form-select mb-3" required>
                                        <option value="">-- Pilih Kurir --</option>
                                        <option value="jne"> JNE</option>
                                        <option value="tiki"> Tiki</option>
                                        <option value="pos"> Pos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <button id="cekButton" type="button" class="btn btn-primary" onclick="retrieveOngkir()" disabled>Cek Ongkir</button>
                            </div>
                            <input id="berat" name="berat" type="hidden" value="1">
                            <div class="col-lg-12">
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Nama Kurir</th>
                                                <th>Paket</th>
                                                <th>Harga</th>
                                                <th>Estimasi</th>
                                                <th>Pilih</th>
                                            </tr>
                                        </thead>
                                        <tbody id="kurir_table">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="col-lg-12 mt-4">
                                <div class="additional-info-wrap">
                                    <h4 class="title">Additional information</h4>
                                    <div class="additional-info">
                                        <label class="mb-2">Order notes</label>
                                        <textarea placeholder="Notes about your order, e.g. special notes for delivery." name="message"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="your-order-area">
                        <h3 class="title">Your order</h3>
                        
                        <div class="billing-select mb-20px">
                            <label>Botol <abbr class="required text-danger" title="required">*</abbr></label>
                            <select name="botol_id" id="botol_id" class="form-select mb-3" required>
                                <option value="" selected disabled>-- Pilih Botol --</option>
                                @foreach ($botol as $valBotol)
                                <option value="{{ $valBotol->id }}" data-ukuran="{{ $valBotol->ukuran }}">{{ $valBotol->tipe_botol.' '.$valBotol->ukuran }} ml</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="your-order-wrap gray-bg-4 mt-4">
                            <div class="your-order-product-info">
                                <div class="your-order-top">
                                    <ul>
                                        <li>Product</li>
                                        <li>Total</li>
                                    </ul>
                                </div>
                                <div class="your-order-middle">
                                    <ul>
                                        @foreach ($dataCart as $valCart)
                                        <input type="hidden" name="produk_id[]" value="{{ $valCart->produk_id }}">
                                        <input type="hidden" name="harga[]" value="{{ $valCart->harga }}">
                                        <input type="hidden" name="id_cart[]" value="{{ $valCart->id }}">
                                        <input type="hidden" name="qty[]" value="{{ $valCart->qty }}">
                                        <li>
                                            <span class="order-middle-left">{{ $valCart->nama_produk }} X {{ $valCart->qty }}</span>
                                            <span class="order-price" id="price-{{ $valCart->id }}">{{ number_format($valCart->harga * $valCart->qty,2) }}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="your-order-bottom">
                                    <ul>
                                        <li class="your-order-shipping">Subtotal</li>
                                        <li id="total-subtotal"></li>
                                    </ul>
                                </div>
                                <div class="your-order-total">
                                    <ul>
                                        <li class="order-total">Total</li>
                                        <li>
                                            <input type="hidden" id="total-harga" name="total_pembayaran" value="">
                                            <b class="total-price" id="total-price"><span></span></b>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="payment-method">
                                <div class="billing-select mb-20px">
                                    <h4 class="title mt-3 mb-2">Metode Pembayaran</h4>
                                    <select name="payment_mmethod" class="form-select mb-3" required>
                                        <option value="" selected disabled>-- Pilih Metode Pembayaran --</option>
                                        <option value="1">Bank Transfer</option>
                                        <option value="2">Qris</option>
                                        <option value="3">COD</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="Place-order mt-25">
                            <button type="submit" class="btn btn--lg btn-primary my-2 my-sm-0 w-100">Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- checkout area end -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#provinsi_id').on('change', function() {
            var provinceID = $(this).val();
            if(provinceID) {
                $.ajax({
                    url: "{{ URL::to('getCity/') }}/" + provinceID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        $('#city').empty();
                        $('#city').append('<option value="">-- Pilih Kota --</option>');
                        $.each(data, function(key, value) {
                            $('#city').append('<option value="'+ value.id +'">'+ value.city_name +'</option>');
                        });
                    }
                });
            } else {
                $('#city').empty();
                $('#city').append('<option value="">Pilih Kota</option>');
            }
        });
    });
</script>
<script type="text/javascript">
    document.getElementById('kurir').addEventListener('change', function() {
        var kurir = this.value;
        var cekButton = document.getElementById('cekButton');
        
        // Jika ada kurir yang dipilih, aktifkan tombol "Cek"
        if (kurir !== "") {
            cekButton.removeAttribute('disabled');
        } else {
            cekButton.setAttribute('disabled', 'disabled');
        }
    });

    function retrieveOngkir(){
        var kurir   = $('#kurir').val();
        var tujuan  = $('#city').val();
        var berat   = 1000;

        $.ajax({
            url : "{{ URL::to('get-kurir?kurir=') }}" +kurir+"&asal=152"+"&tujuan="+tujuan+"&berat="+berat,
            type: "GET",
            dataType: "JSON",
            success: function(data){ 
                $('#kurir_table').html(data.responseText);
            },

            error:function(data){
                console.log("error, ",data.responseText);
                $('#kurir_table').html(data.responseText);
            }
        });
    }

</script>
<script>
    document.getElementById('botol_id').addEventListener('change', calculateTotal);

    document.querySelectorAll('.shipping-cost-radio').forEach(function(radio) {
        radio.addEventListener('change', calculateTotal);
    });

    function calculateTotal() {
        var selectedOption = document.getElementById('botol_id').options[document.getElementById('botol_id').selectedIndex];
        var ukuranBotol = parseFloat(selectedOption.getAttribute('data-ukuran')) || 1; // Ambil ukuran botol, default 1 jika null

        var totalSubtotal = 0;

        @foreach ($dataCart as $valCart)
            var qty = {{ $valCart->qty }};
            var hargaProduk = {{ $valCart->harga }};
            
            // Hitung subtotal untuk produk ini (harga × qty × ukuran botol)
            var subtotal = hargaProduk * qty * ukuranBotol;
            
            // Tambahkan subtotal ini ke total subtotal
            totalSubtotal += subtotal;
        @endforeach

        // Update total subtotal di footer
        document.getElementById('total-subtotal').textContent = "Rp " + totalSubtotal.toFixed(2);

        var shippingCost = 0;
        var selectedShipping = document.querySelector('.shipping-cost-radio:checked');

        if (selectedShipping) {
            shippingCost = parseFloat(selectedShipping.value); // Ambil nilai ongkos kirim dari radio button yang dipilih
        }

        // Hitung total harga keseluruhan (subtotal + ongkos kirim)
        var totalPrice = totalSubtotal + shippingCost;

        // Update total harga di footer
        document.getElementById('total-price').textContent = "Rp " + totalPrice.toFixed(2);
        document.getElementById('total-harga').value = totalPrice;
    }
    document.addEventListener('change', function (event) {
        if (event.target.classList.contains('shipping-cost-radio')) {
            calculateTotal(); // Panggil fungsi setiap kali radio button diubah
        }
    });
</script>
@endsection