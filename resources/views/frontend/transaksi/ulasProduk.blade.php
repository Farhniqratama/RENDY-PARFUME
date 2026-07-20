@extends('frontend.layouts.default')
@section('title', __( 'Review Produk' ))
@section('content')

<!-- CSS untuk penataan bintang -->
<style type="text/css">
    .rating {
      display: inline-block;
      position: relative;
      height: 50px;
      line-height: 50px;
      font-size: 1.5rem;
      margin-bottom: 15px;
    }
    .rating label {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      cursor: pointer;
    }
    .rating label:last-child {
      position: static;
    }
    .rating label:nth-child(1) { z-index: 5; }
    .rating label:nth-child(2) { z-index: 4; }
    .rating label:nth-child(3) { z-index: 3; }
    .rating label:nth-child(4) { z-index: 2; }
    .rating label:nth-child(5) { z-index: 1; }
    .rating label input {
      position: absolute;
      top: 0;
      left: 0;
      opacity: 0;
    }
    .rating label .icon {
      float: left;
      color: transparent;
      font-size: 1.7rem;
    }
    .rating label:last-child .icon {
      color: #ccc;
    }
    .rating:not(:hover) label input:checked ~ .icon,
    .rating:hover label:hover input ~ .icon {
      color: gold;
    }
    .rating label input:focus:not(:checked) ~ .icon:last-child {
      color: #ccc;
      text-shadow: 0 0 5px #09f;
    }
</style>

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Review Produk</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ URL::to('histori-transaksi') }}">Histori Transaksi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Review Produk</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- review section start -->
<section class="blog-section pt-80 pb-80">
    <div class="container">
        <div class="row">
            @foreach ($detail as $key => $value)
            <div class="col-lg-8 col-md-12 mb-4 mb-lg-0">
                <div class="blog-post">
                    <div class="blog-thumb mb-30">
                        <img src="{{ asset('upload/produk/'.$value->gambar) }}" alt="blog-thumb" style="max-width: 250px; border-radius: 8px;">
                    </div>
                    <div class="blog-content">
                        <h4 class="title mb-10">{{ $value->nama_produk }}</h4>
                        <p class="text">{{ $value->deskripsi }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="blog-comment-form">
                    <h4 class="title mb-20 text-capitalize">Tinggalkan Ulasan</h4>
                    <form action="{{ URL::to('do-add-review/'.$value->id) }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-12 mb-20">
                                <label>Rating <span class="text-danger">*</span></label><br>
                                <div class="rating">
                                    <label>
                                        <input type="radio" name="stars" value="0" required>
                                    </label>
                                    <label>
                                        <input type="radio" name="stars" value="1">
                                        <span class="icon">★</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stars" value="2">
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stars" value="3">
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>   
                                    </label>
                                    <label>
                                        <input type="radio" name="stars" value="4">
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stars" value="5">
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                        <span class="icon">★</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mb-20">
                                <label>Komentar <span class="text-danger">*</span></label>
                                <textarea name="comment" class="form-control" placeholder="Tuliskan pengalaman Anda menggunakan produk ini..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-dark btn--md w-100" type="submit">Submit Review</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- review section end -->

<script>
    // Menampilkan rating yang dipilih
    const stars = document.querySelectorAll('.rating input');
    
    stars.forEach(star => {
        star.addEventListener('change', function () {
            console.log(`Rating yang dipilih: ${this.value} bintang`);
        });
    });
</script>

@endsection