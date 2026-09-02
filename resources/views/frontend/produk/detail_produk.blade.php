@extends('frontend.layouts.default')
@section('title', __( 'Detail Produk' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center mb-15">
                    <h2 class="title text-dark text-capitalize">Detail Produk</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ URL::to('list-produk') }}">Produk</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama_produk }}</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- product-single start -->
<section class="product-single theme1 pt-60">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="position-relative">
                    <span class="badge badge-danger top-right">New</span>
                </div>
                <div class="product-sync-init mb-20">
                    @if(isset($images) && count($images) > 0)
                        @foreach($images as $gambar)
                        <div class="single-product">
                            <div class="product-thumb">
                                <img src="{{ asset('upload/produk/'.$gambar->gambar) }}" alt="product-thumb" />
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="single-product">
                            <div class="product-thumb">
                                <img src="{{ asset('looki/assets/img/product/1.png') }}" alt="product-thumb" />
                            </div>
                        </div>
                    @endif
                </div>

                <div class="product-sync-nav single-product">
                    @if(isset($images) && count($images) > 0)
                        @foreach($images as $gambar)
                        <div class="single-product">
                            <div class="product-thumb">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('upload/produk/'.$gambar->gambar) }}" alt="product-thumb" />
                                </a>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="single-product">
                            <div class="product-thumb">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('looki/assets/img/product/1.png') }}" alt="product-thumb" />
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="single-product-info">
                    <div class="single-product-head">
                        <h2 class="title mb-20">{{ $produk->nama_produk }}</h2>
                        <div class="star-content mb-20">
                            <span class="star-on"><i class="ion-ios-star"></i> </span>
                            <span class="star-on"><i class="ion-ios-star"></i> </span>
                            <span class="star-on"><i class="ion-ios-star"></i> </span>
                            <span class="star-on"><i class="ion-ios-star"></i> </span>
                            <span class="star-on"><i class="ion-ios-star"></i> </span>
                            <a href="#" id="write-comment"><span class="ms-2"><i class="far fa-comment-dots"></i></span>
                                Read reviews <span>({{ count($review ?? []) }})</span></a>
                        </div>
                    </div>
                    <div class="product-body mb-40">
                        <div class="d-flex align-items-center mb-30">
                            <span class="product-price me-2">
                                <span class="onsale">Rp {{ number_format($produk->harga) }}</span>
                            </span>
                        </div>
                        <p>Kategori: {{ $kategori->nama_kategori ?? '-' }}</p>
                        <p>{!! $produk->deskripsi !!}</p>
                    </div>
                    
                    <form action="{{ URL::to('add-to-keranjang') }}" method="POST">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        <div class="product-footer">
                            <div class="product-count style d-flex flex-column flex-sm-row mt-30 mb-30">
                                <div class="count d-flex">
                                    <input type="number" min="1" max="100" step="1" value="1" name="qty" />
                                    <div class="button-group">
                                        <button type="button" class="count-btn increment">
                                            <i class="fas fa-chevron-up"></i>
                                        </button>
                                        <button type="button" class="count-btn decrement">
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-dark btn--xl mt-5 mt-sm-0">
                                        <span class="me-2"><i class="ion-android-add"></i></span>
                                        Add to cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- product-single end -->

<!-- product tab start -->
<div class="product-tab theme1 bg-white pt-60 pb-80">
    <div class="container">
        <div class="product-tab-nav">
            <div class="row align-items-center">
                <div class="col-12">
                    <nav class="product-tab-menu single-product">
                        <ul class="nav nav-pills justify-content-center" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Deskripsi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Ulasan ({{ count($review ?? []) }})</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!-- product-tab-nav end -->
        <div class="row">
            <div class="col-12">
                <div class="tab-content" id="pills-tabContent">
                    <!-- first tab-pane -->
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="single-product-desc">
                            <p>{!! $produk->deskripsi !!}</p>
                        </div>
                    </div>
                    <!-- second tab-pane -->
                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        <div class="single-product-desc">
                            <div class="row">
                                <div class="col-lg-7">
                                    <div class="review-wrapper">
                                        @foreach($review ?? [] as $valUlasan)
                                        <div class="single-review">
                                            <div class="review-img">
                                                <img src="{{ asset('looki') }}/assets/img/testimonial-image/1.png" alt="" />
                                            </div>
                                            <div class="review-content">
                                                <div class="review-top-wrap">
                                                    <div class="review-left">
                                                        <div class="review-name">
                                                            <h4>{{ $valUlasan->nama }}</h4>
                                                        </div>
                                                        <div class="rating-product">
                                                            @for($i = 0; $i < $valUlasan->rating; $i++)
                                                                <i class="ion-android-star"></i>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="review-bottom">
                                                    <p>{{ $valUlasan->review }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- product tab end -->

<!-- AI Smart Recommendation start -->
<section class="product-tab bg-light pt-40 pb-50" style="border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; background: #f8fafc !important;">
  <div class="container">
    <div class="product-tab-nav mb-30">
      <div class="row align-items-center">
        <div class="col-12">
          <div class="section-title text-center">
            <span class="badge bg-primary mb-2 px-3 py-2" style="background: #233876 !important; font-size: 0.8rem; border-radius: 20px;">
              <i class="ion-ios-sparkles"></i> AI Recommender Engine
            </span>
            <h3 class="title pb-1 mb-1" style="color: #233876; font-weight: 800;">Rekomendasi Parfum Serupa (Kemiripan Aroma)</h3>
            <p class="text-muted small">Algoritma Cosine Similarity mencocokkan wangi berdasarkan keselarasan top, heart, & base notes.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="row" id="aiSimilarContainer">
      <div class="col-12 text-center py-3">
        <div class="spinner-border text-primary" role="status"></div>
      </div>
    </div>
  </div>
</section>
<!-- AI Smart Recommendation end -->

<script>
document.addEventListener("DOMContentLoaded", function () {
    let pId = {{ $produk->id }};
    fetch("{{ URL::to('/api/product-similar') }}/" + pId + "?limit=4")
        .then(res => res.json())
        .then(data => {
            let container = document.getElementById('aiSimilarContainer');
            if (data.status === 'success' && data.recommendations.length > 0) {
                let html = '';
                data.recommendations.forEach(item => {
                    let img = item.gambar ? "{{ asset('upload/produk') }}/" + item.gambar : "{{ asset('rendyparfume.png') }}";
                    html += `
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card h-100 shadow-sm border-0" style="border-radius: 14px; overflow: hidden; background: #ffffff;">
                                <div class="position-relative" style="height: 180px; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                                    <span class="badge position-absolute top-0 start-0 m-2" style="background: #1ee0ac; color: #0b4636; font-weight: 800; border-radius: 12px;">
                                        ✨ ${item.match_percentage}% Match
                                    </span>
                                    <img src="${img}" alt="${item.nama_produk}" style="max-height: 140px; max-width: 90%; object-fit: contain;">
                                </div>
                                <div class="card-body p-3 d-flex flex-column">
                                    <h6 class="fw-bold mb-1"><a href="{{ URL::to('produk-detail') }}/${item.id}" style="color: #233876;">${item.nama_produk}</a></h6>
                                    <div class="text-primary fw-bold mb-2">Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</div>
                                    <div class="d-flex gap-1 flex-wrap mb-3">
                                        ${item.top_accords.map(a => `<span class="badge bg-light text-dark border" style="font-size:0.65rem;">${a}</span>`).join('')}
                                    </div>
                                    <a href="{{ URL::to('produk-detail') }}/${item.id}" class="btn btn-sm btn-outline-primary mt-auto w-100 fw-bold" style="border-color: #233876; color: #233876;">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    `;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="col-12 text-center text-muted small">Tidak ada produk terkait.</div>';
            }
        })
        .catch(err => {
            document.getElementById('aiSimilarContainer').style.display = 'none';
        });
});
</script>

<!-- produk lainnya start -->
<section class="product-tab bg-white pt-50 pb-80">
  <div class="container">
    <div class="product-tab-nav mb-50">
      <div class="row align-items-center">
        <div class="col-12">
          <div class="section-title text-center">
            <h2 class="title pb-3 mb-3">Produk Lainnya</h2>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="product-slider-init theme1 slick-nav">
          @foreach ($produkLainya as $valProdukLainya)
          <div class="slider-item">
            <div class="card product-card">
              <div class="card-body p-0">
                <div class="media flex-column">
                  <div class="product-thumbnail position-relative">
                    <span class="badge badge-success top-right">Best</span>
                    <a href="{{ URL::to('produk-detail/'.$valProdukLainya->id) }}">
                      <img class="first-img" src="{{ asset('upload/produk/'.$valProdukLainya->gambar) }}" alt="thumbnail" />
                    </a>
                    <!-- product links -->
                    <ul class="actions d-flex justify-content-center">
                      <li>
                        <a class="action" href="{{ URL::to('add-to-cart/'.$valProdukLainya->id) }}">
                          <span data-bs-toggle="tooltip" data-placement="bottom" title="add to cart" class="icon-bag"></span>
                        </a>
                      </li>
                      <li>
                        <a class="action" href="{{ URL::to('produk-detail/'.$valProdukLainya->id) }}">
                          <span data-bs-toggle="tooltip" data-placement="bottom" title="Quick view" class="icon-magnifier"></span>
                        </a>
                      </li>
                    </ul>
                  </div>
                  <div class="media-body">
                    <div class="product-desc">
                      <h3 class="title">
                        <a href="{{ URL::to('produk-detail/'.$valProdukLainya->id) }}">{{ $valProdukLainya->nama_produk }}</a>
                      </h3>
                      <div class="star-rating">
                        <span class="ion-ios-star"></span>
                        <span class="ion-ios-star"></span>
                        <span class="ion-ios-star"></span>
                        <span class="ion-ios-star"></span>
                        <span class="ion-ios-star de-selected"></span>
                      </div>
                      <div class="d-flex align-items-center justify-content-between">
                        <h6 class="product-price">Rp {{ number_format($valProdukLainya->harga) }}</h6>
                        <a href="{{ URL::to('add-to-cart/'.$valProdukLainya->id) }}" class="pro-btn"><i class="icon-basket"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
<!-- produk lainnya end -->

@endsection