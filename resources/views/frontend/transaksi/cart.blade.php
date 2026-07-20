@extends('frontend.layouts.default')
@section('title', __( 'Cart' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Keranjang Belanja</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Cart</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- cart section start -->
<section class="whish-list-section theme1 pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="title mb-30 pb-25 text-capitalize">Your cart items</h3>
                <div class="table-responsive">
                    @if(count($dataCart) > 0)
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" scope="col">Product Image</th>
                                <th class="text-center" scope="col">Product Name</th>
                                <th class="text-center" scope="col">Price</th>
                                <th class="text-center" scope="col">Qty</th>
                                <th class="text-center" scope="col">Subtotal</th>
                                <th class="text-center" scope="col">action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($dataCart as $key => $value)
                            @php $total+= $value->harga * $value->qty; @endphp
                            <tr>
                                <th class="text-center" scope="row">
                                    <a href="{{ URL::to('produk-detail/'.$value->produk_id) }}">
                                        <img src="{{ asset('upload/produk/'.$value->gambar) }}" alt="img" style="width: 80px;" />
                                    </a>
                                </th>
                                <td class="text-center">
                                    <span class="whish-title">
                                        <a href="{{ URL::to('produk-detail/'.$value->produk_id) }}">{{ $value->nama_produk }}</a>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="whish-list-price amount" data-id="{{ $value->id }}" data-price="{{ $value->harga }}"> Rp {{ number_format($value->harga) }} </span>
                                </td>
                                <td class="text-center">
                                    <div class="product-count style">
                                        <div class="count d-flex justify-content-center">
                                            <input type="number" class="qty-input" min="1" max="99" step="1" value="{{ $value->qty }}" data-id="{{ $value->id }}" readonly />
                                            <div class="button-group">
                                                <button class="count-btn increment quantity-plus" data-id="{{ $value->id }}">
                                                    <i class="fas fa-chevron-up"></i>
                                                </button>
                                                <button class="count-btn decrement quantity-minus" data-id="{{ $value->id }}">
                                                    <i class="fas fa-chevron-down"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="whish-list-price total-payment" data-id="{{ $value->id }}">Rp {{ number_format($value->harga * $value->qty) }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ URL::to('delete-cart/'.$value->id) }}">
                                        <span class="trash"><i class="fas fa-trash-alt"></i> </span>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x mb-3 text-muted"></i>
                        <h4 class="text-muted">Keranjang Anda Kosong</h4>
                        <p>Sepertinya Anda belum menambahkan produk apapun ke keranjang.</p>
                        <a href="{{ URL::to('/') }}" class="btn btn-primary mt-3">Lanjutkan Belanja</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!-- cart section end -->

@if(count($dataCart) > 0)
<div class="check-out-section pb-80">
    <div class="container">
        <div class="row justify-content-end">
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="your-order-area">
                    <div class="your-order-wrap gray-bg-4">
                        <div class="your-order-product-info">
                            <div class="your-order-total mb-0">
                                <ul>
                                    <li class="order-total">Total</li>
                                    <li class="grand-total-amount">Rp {{ number_format($total) }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="Place-order mt-25">
                        <a class="btn btn--lg btn-primary my-2 my-sm-0 w-100 text-center" href="{{ URL::to('checkout') }}">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function () {
        $(".quantity-minus").off("click").on("click", function (event) {
            event.preventDefault();

            const id = $(this).data("id");
            const input = $(`.qty-input[data-id="${id}"]`);
            let qty = parseInt(input.val()) || 0; 

            if (qty > 1) {
                qty -= 1; 
            }
            input.val(qty);
            const price = parseFloat($(`.amount[data-id="${id}"]`).data("price")) || 0;
            const newTotal = price * qty;
            $(`.total-payment[data-id="${id}"]`).text(formatRupiah(newTotal));
            updateQty(id, qty, newTotal);
        });

        $(".quantity-plus").off("click").on("click", function (event) {
            event.preventDefault();

            const id = $(this).data("id");
            const input = $(`.qty-input[data-id="${id}"]`);
            let qty = parseInt(input.val()) || 0; 
            if (qty < 99) {
                qty += 1; 
            }
            input.val(qty); 
            const price = parseFloat($(`.amount[data-id="${id}"]`).data("price")) || 0;

            const newTotal = price * qty;

            $(`.total-payment[data-id="${id}"]`).text(formatRupiah(newTotal));

            updateQty(id, qty, newTotal);
        });

        function updateQty(id, qty, total) {
            $.ajax({
                url: "{{ URL::to('update-quantity') }}", 
                method: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr("content"),
                    id: id,
                    qty: qty,
                    total: total
                },
                success: function (response) {
                    console.log("Quantity and total updated successfully!", response);
                    updateGrandTotal();
                },
                error: function (xhr) {
                    console.error("Error updating quantity", xhr.responseText);
                }
            });
        }

        function updateGrandTotal() {
            let grandTotal = 0;
            $(".qty-input").each(function() {
                let id = $(this).data("id");
                let qty = parseInt($(this).val()) || 0;
                let price = parseFloat($(`.amount[data-id="${id}"]`).data("price")) || 0;
                grandTotal += (qty * price);
            });
            $(".grand-total-amount").text(formatRupiah(grandTotal));
        }

        function formatRupiah(angka) {
            return angka.toLocaleString("id-ID", { style: "currency", currency: "IDR" }).replace("IDR", "Rp ");
        }
    });
</script>

@endsection