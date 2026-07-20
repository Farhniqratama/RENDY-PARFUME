@extends('frontend.layouts.default')
@section('title', __( 'Produk' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center mb-15">
                    <h2 class="title text-dark text-capitalize">Semua Produk</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Produk</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- product tab start -->
<div class="product-tab bg-white pt-80 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mb-30">
                <div class="grid-nav-wraper bg-lighten2 mb-30">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <nav class="shop-grid-nav">
                                <ul class="nav nav-pills align-items-center" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">
                                            <i class="fa fa-th"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <!-- product-tab-nav end -->
                <div class="tab-content" id="pills-tabContent">
                    <!-- first tab-pane -->
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="row grid-view theme1">
                            @if(!empty($produk[0]))
                                @foreach ($produk as $valProduk)
                                <div class="col-sm-6 col-lg-4 col-xl-3 mb-30">
                                    <div class="card product-card">
                                        <div class="card-body">
                                            <div class="product-thumbnail position-relative">
                                                <span class="badge badge-danger top-right">New</span>
                                                <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">
                                                    <img class="first-img" src="{{ asset('upload/produk/'.$valProduk->gambar) }}" alt="thumbnail" />
                                                </a>
                                                <!-- product links -->
                                                <ul class="actions d-flex justify-content-center">
                                                    <li>
                                                        <a class="action" href="{{ URL::to('add-to-cart/'.$valProduk->id) }}">
                                                            <span data-bs-toggle="tooltip" data-placement="bottom" title="add to cart" class="icon-bag"></span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="action" href="{{ URL::to('produk-detail/'.$valProduk->id) }}">
                                                            <span data-bs-toggle="tooltip" data-placement="bottom" title="Quick view" class="icon-magnifier"></span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="product-desc py-0 px-0">
                                                <h3 class="title">
                                                    <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">{{ $valProduk->nama_produk }}</a>
                                                </h3>
                                                <div class="star-rating">
                                                    <span class="ion-ios-star"></span>
                                                    <span class="ion-ios-star"></span>
                                                    <span class="ion-ios-star"></span>
                                                    <span class="ion-ios-star"></span>
                                                    <span class="ion-ios-star de-selected"></span>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="product-price">Rp {{ number_format($valProduk->harga) }}</span>
                                                    <a href="{{ URL::to('add-to-cart/'.$valProduk->id) }}" class="pro-btn">
                                                        <i class="icon-basket"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="col-12 text-center py-5">
                                    <h3 class="text-muted"><i class="icon-info"></i> Belum ada produk</h3>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if(!empty($produk[0]))
                <div class="row">
                    <div class="col-12">
                        <nav class="pagination-section mt-30">
                            {{ $produk->links('vendor.pagination.bootstrap-4') }}
                        </nav>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- product tab end -->

@endsection