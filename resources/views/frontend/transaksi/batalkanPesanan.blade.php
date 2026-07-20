@extends('frontend.layouts.default')
@section('title', __( 'Batalkan Pesanan' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Batalkan Pesanan</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ URL::to('histori-transaksi') }}">Histori Transaksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Batalkan Pesanan</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- batal start -->
<div class="login-register-area pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-12 ms-auto me-auto">
                <div class="login-register-wrapper">
                    <div class="login-register-tab-list nav">
                        <a class="active" data-bs-toggle="tab" href="#lg1">
                            <h4>Form Pembatalan Pesanan</h4>
                        </a>
                    </div>
                    <div class="tab-content">
                        <div id="lg1" class="tab-pane active">
                            <div class="login-form-container">
                                <div class="login-register-form">
                                    <form action="{{ URL::to('do-batalkan-pesanan') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="id_transaksi" value="{{ $data->id }}">
                                        
                                        <div class="mb-4">
                                            <label class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="message" rows="4" required placeholder="Jelaskan alasan pembatalan..."></textarea>
                                        </div>
                                        
                                        <div class="button-box text-center mt-4">
                                            <button type="submit" class="btn btn-dark btn--md w-100">
                                                <span>Batalkan Pesanan</span>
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
<!-- batal end -->

@endsection