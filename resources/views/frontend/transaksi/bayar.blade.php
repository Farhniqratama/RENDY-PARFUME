@extends('frontend.layouts.default')
@section('title', __( 'Pembayaran' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Pembayaran</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ URL::to('histori-transaksi') }}">Histori Transaksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- payment start -->
<div class="login-register-area pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-12 ms-auto me-auto">
                <div class="login-register-wrapper">
                    <div class="login-register-tab-list nav">
                        <a class="active" data-bs-toggle="tab" href="#lg1">
                            <h4>Upload Bukti Pembayaran</h4>
                        </a>
                    </div>
                    <div class="tab-content">
                        <div id="lg1" class="tab-pane active">
                            <div class="login-form-container">
                                <div class="login-register-form text-center">
                                    <p class="mb-4">Silahkan lakukan pembayaran dengan scan QRIS di bawah ini, lalu upload bukti pembayaran Anda.</p>
                                    
                                    <div class="mb-4">
                                        <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS" class="img-fluid" style="max-width: 300px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                    </div>

                                    <form action="{{ URL::to('do-bayar') }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id_transaksi" value="{{ $id_transaksi }}">
                                        
                                        <div class="d-flex align-items-center justify-content-center mb-3">
                                            <input class="form-control me-2" type="file" name="image" required style="max-width: 300px;">
                                        </div>
                                        
                                        <div class="button-box mt-4">
                                            <button type="submit" class="btn btn-dark btn--md">
                                                <span>Upload</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- payment end -->

@endsection