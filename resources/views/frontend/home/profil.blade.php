@extends('frontend.layouts.default')
@section('title', __('Profil Saya'))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Profil Saya</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil Saya</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- my account wrapper start -->
<div class="my-account-wrapper pt-80 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- My Account Page Start -->
                <div class="myaccount-page-wrapper">
                    <!-- My Account Tab Menu Start -->
                    <div class="row">
                        <div class="col-lg-3 col-md-4">
                            <div class="myaccount-tab-menu nav" role="tablist">
                                <div class="profile-img-container text-center mb-4">
                                    <img src="{{ asset('user2.png') }}" class="profile-img rounded-circle border border-2 border-secondary p-1" style="width:100px; height:100px; object-fit:cover;">
                                    <h5 class="mt-3 mb-0">{{ $detailData->nama }}</h5>
                                </div>
                                <a href="#account-info" class="active" data-bs-toggle="tab"><i class="fa fa-user"></i> Akun Saya</a>
                                <a href="#address-edit" data-bs-toggle="tab"><i class="fa fa-map-marker"></i> Alamat</a>
                                <a href="{{ URL::to('logout-user') }}"><i class="fa fa-sign-out"></i> Logout</a>
                            </div>
                        </div>
                        <!-- My Account Tab Menu End -->

                        <!-- My Account Tab Content Start -->
                        <div class="col-lg-9 col-md-8">
                            <div class="tab-content" id="myaccountContent">
                                @include('layouts.partials.notification')
                                @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Success!</strong> {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endif

                                <!-- Single Tab Content Start -->
                                <div class="tab-pane fade show active" id="account-info" role="tabpanel">
                                    <div class="myaccount-content">
                                        <h3>Detail Akun</h3>
                                        <div class="account-details-form">
                                            <form action="{{ URL::to('update-profile') }}" method="post">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-lg-12 mb-30">
                                                        <input id="display-name" name="nama" placeholder="Nama Lengkap" type="text" value="{{ $detailData->nama }}" required />
                                                    </div>
                                                    <div class="col-lg-12 mb-30">
                                                        <input id="email" name="email" placeholder="Email Address" type="email" value="{{ $detailData->email }}" required />
                                                    </div>
                                                    <div class="col-lg-12 mb-30">
                                                        <input id="phone" name="no_telp" placeholder="No Telepon" type="text" value="{{ $detailData->no_telp }}" required />
                                                    </div>

                                                    <div class="col-12 mb-30">
                                                        <h4>Ubah Kata Sandi</h4>
                                                    </div>
                                                    <div class="col-12 mb-30">
                                                        <input id="current-pwd" name="acc-password" placeholder="Kata Sandi Saat Ini" type="password" />
                                                    </div>
                                                    <div class="col-lg-6 mb-30">
                                                        <input id="new-pwd" name="newPassword" placeholder="Kata Sandi Baru" type="password" />
                                                    </div>
                                                    <div class="col-lg-6 mb-30">
                                                        <input id="confirm-pwd" name="confirmNewPassword" placeholder="Konfirmasi Kata Sandi Baru" type="password" />
                                                    </div>
                                                    <div class="col-12">
                                                        <button class="btn btn-dark btn--md" type="submit">Simpan Perubahan</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Single Tab Content End -->

                                <!-- Single Tab Content Start -->
                                <div class="tab-pane fade" id="address-edit" role="tabpanel">
                                    <div class="myaccount-content">
                                        <h3>Alamat Penagihan & Pengiriman</h3>
                                        <div class="account-details-form">
                                            <form action="{{ URL::to('update-alamat-profile') }}" method="post">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-lg-12 mb-30">
                                                        <select name="provinsi_id" id="provinsi_id" class="form-select" required>
                                                            <option value="">-- Pilih Provinsi --</option>
                                                            @foreach($provinsi as $vp)
                                                            <option value="{{ $vp->id }}" @if(!empty($alamat) && $alamat->provinsi_id == $vp->id) selected @endif>{{ $vp->province_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-12 mb-30">
                                                        <select name="kota_id" id="city" class="form-select" required>
                                                            <option value="">-- Pilih Kota --</option>
                                                            @if(!empty($alamat))
                                                            @foreach($kota as $vp)
                                                            <option value="{{ $vp->id }}" @if($alamat->kota_id == $vp->id) selected @endif>{{ $vp->city_name }}</option>
                                                            @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-12 mb-30">
                                                        <input type="text" name="alamat_lengkap" placeholder="Alamat Lengkap" value="{{ $alamat->alamat_lengkap ?? '' }}" required />
                                                    </div>
                                                    <div class="col-lg-12 mb-30">
                                                        <input type="text" name="kode_pos" placeholder="Kode Pos" value="{{ $alamat->kode_pos ?? '' }}" required />
                                                    </div>
                                                    <div class="col-12">
                                                        <button class="btn btn-dark btn--md" type="submit">Simpan Alamat</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Single Tab Content End -->
                            </div>
                        </div> <!-- My Account Tab Content End -->
                    </div>
                </div> <!-- My Account Page End -->
            </div>
        </div>
    </div>
</div>
<!-- my account wrapper end -->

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

@endsection