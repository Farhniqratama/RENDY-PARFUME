@extends('frontend.layouts.default')
@section('title', __( 'Lupa Password' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Lupa Password</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Lupa Password</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- login area start -->
<div class="login-register-area pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-12 ms-auto me-auto">
                <div class="login-register-wrapper">
                    <div class="login-register-tab-list nav">
                        <a class="active" data-bs-toggle="tab" href="#lg1">
                            <h4>Input New Password</h4>
                        </a>
                    </div>
                    <div class="tab-content">
                        <div id="lg1" class="tab-pane active">
                            <div class="login-form-container">
                                <div class="login-register-form">
                                    @include('layouts.partials.notification')
                                    <form action="{{ URL::to('do-forgot-password') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="pelanggan_id" value="{{ $checkUser->id }}">
                                        
                                        <div class="mb-4">
                                            <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                                            <input type="password" name="password" class="form-control" required placeholder="Masukkan password baru">
                                        </div>
                                        
                                        <div class="button-box mt-4">
                                            <button type="submit" class="btn btn-dark btn--md w-100">
                                                <span>Simpan Password Baru</span>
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
<!-- login area end -->

@endsection