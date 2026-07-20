@extends('frontend.layouts.default')

@section('content')

<section class="bg-light">

  <div class="main-slider dots-style theme1">
    @foreach ($banner as $key => $valBanner)
    <div class="slider-item bg-img" style="background-image: url('{{ asset('uploads/banner/'.$valBanner->banner) }}'); background-size: cover; background-position: center;">
      <div class="container">
        <div class="row align-items-center slider-height">
          <div class="col-12">
            <div class="slider-content animated" data-animation-in="fadeInUp" data-delay-in=".100" style="background: rgba(255, 255, 255, 0.85); padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); backdrop-filter: blur(8px); display: inline-block;">
              <p class="text animated" data-animation-in="fadeInLeft" data-delay-in=".400" style="color: #333; font-weight: bold; letter-spacing: 2px;">
                NEW COLLECTION
              </p>
              <h2 class="title">
                <span class="animated d-block" data-animation-in="fadeInRight" data-delay-in=".800" style="color: #000;">{{ $valBanner->nama_banner ?? 'Discover Rendy Parfume' }}</span>
              </h2>
              <a href="{{ URL::to('list-produk') }}" class="btn btn-dark btn--lg animated mt-45 mt-sm-25" data-animation-in="fadeInLeft" data-delay-in="1.9">Shop now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</section>
<!-- main slider end -->

<!-- staic media start -->
<section class="static-media-section theme-bg py-45">
  <div class="container">
    <div class="static-media-wrap p-0">
      <div class="row">
        <div class="col-lg-3 col-sm-6 py-3">
          <div class="d-flex static-media2 flex-column flex-sm-row">
            <img
              class="align-self-center mb-2 mb-sm-0 me-auto me-sm-3"
              src="{{ asset('looki/assets/img/icon/2.png') }}"
              alt="icon"
            />
            <div class="media-body">
              <h4 class="title text-capitalize text-white">Free Shipping</h4>
              <p class="text text-white">On all orders over $75.00</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6 py-3">
          <div class="d-flex static-media2 flex-column flex-sm-row">
            <img
              class="align-self-center mb-2 mb-sm-0 me-auto me-sm-3"
              src="{{ asset('looki/assets/img/icon/3.png') }}"
              alt="icon"
            />
            <div class="media-body">
              <h4 class="title text-capitalize text-white">Free Returns</h4>
              <p class="text text-white">Returns are free within 9 days</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6 py-3">
          <div class="d-flex static-media2 flex-column flex-sm-row">
            <img
              class="align-self-center mb-2 mb-sm-0 me-auto me-sm-3"
              src="{{ asset('looki/assets/img/icon/5.png') }}"
              alt="icon"
            />
            <div class="media-body">
              <h4 class="title text-capitalize text-white">Support 24/7</h4>
              <p class="text text-white">Contact us 24 hours a day</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6 py-3">
          <div class="d-flex static-media2 flex-column flex-sm-row">
            <img
              class="align-self-center mb-2 mb-sm-0 me-auto me-sm-3"
              src="{{ asset('looki/assets/img/icon/4.png') }}"
              alt="icon"
            />
            <div class="media-body">
              <h4 class="title text-capitalize text-white">
                100% Payment Secure
              </h4>
              <p class="text text-white">Your payment are safe with us.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- staic media end -->
<!-- common banner  start -->
<div class="common-banner bg-white pb-50 pt-80">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-30">
        <div class="banner-thumb">
          <a
            class="zoom-in d-block overflow-hidden position-relative"
            href="shop-grid-4-column.html"
            ><img src="{{ asset('looki/assets/img/banner/5.png') }}" alt="banner-thumb-naile"
          /></a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-30">
        <div class="banner-thumb">
          <a
            class="zoom-in d-block overflow-hidden position-relative"
            href="shop-grid-4-column.html"
          >
            <img src="{{ asset('looki/assets/img/banner/6.png') }}" alt="banner-thumb-naile"
          /></a>
        </div>
      </div>
      <div class="col-lg-6 col-md-12 mb-30">
        <div class="banner-thumb">
          <a
            class="zoom-in d-block overflow-hidden position-relative"
            href="shop-grid-4-column.html"
          >
            <img src="{{ asset('looki/assets/img/banner/4.png') }}" alt="banner-thumb-naile"
          /></a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- common banner  end -->
<!-- popular-section  start -->
<div class="popular-section popular-bg1 theme1 bg-white px-md-5">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="section-title text-center">
          <h2 class="title pb-3 mb-3">Popular products</h2>
          <p class="text">
            Lorem ipsum dolor sit amet consectetur, adipisicing elit.
            Perspiciatis, culpa?
          </p>
        </div>
      </div>
      <div class="col-12">
        <div class="popular-slider-init dots-style">
          @foreach($kategoriList as $index => $kat)
          <div class="slider-item">
            <div class="card popular-card zoom-in d-block overflow-hidden">
              <div class="card-body">
                <a href="{{ URL::to('produk-by-kategori/'.$kat->id) }}" class="thumb-naile">
                  <img
                    class="d-block mx-auto"
                    src="{{ asset('looki/assets/img/popular/'.(($index % 5) + 1).'.png') }}"
                    alt="{{ $kat->nama_kategori }}"
                /></a>
                <h3 class="popular-title">
                  <a href="{{ URL::to('produk-by-kategori/'.$kat->id) }}"> {{ $kat->nama_kategori }}</a>
                </h3>
              </div>
            </div>
          </div>
          @endforeach
          <!-- slider-item end -->
        </div>
      </div>
    </div>
  </div>
</div>
<!-- popular-section  end -->
<!-- product tab start -->
<section class="product-tab bg-white pt-80 pb-80">
  <div class="container">
    <div class="product-tab-nav mb-50">
      <div class="row align-items-center">
        <div class="col-12">
          <div class="section-title text-center">
            <h2 class="title pb-3 mb-3">Our products</h2>
            <p class="text">
              Lorem ipsum dolor sit amet consectetur, adipisicing elit.
              Perspiciatis, culpa?
            </p>
          </div>
        </div>
        <div class="col-12">
          <nav class="product-tab-menu theme1">
            <ul
              class="nav nav-pills justify-content-center"
              id="pills-tab"
              role="tablist"
            >
              <li class="nav-item">
                <a
                  class="nav-link active"
                  id="pills-home-tab"
                  data-bs-toggle="pill"
                  href="#pills-home"
                  role="tab"
                  aria-controls="pills-home"
                  aria-selected="true"
                  >new products</a
                >
              </li>
              <li class="nav-item">
                <a
                  class="nav-link"
                  id="pills-profile-tab"
                  data-bs-toggle="pill"
                  href="#pills-profile"
                  role="tab"
                  aria-controls="pills-profile"
                  aria-selected="false"
                  >onsale</a
                >
              </li>
              <li class="nav-item">
                <a
                  class="nav-link"
                  id="pills-contact-tab"
                  data-bs-toggle="pill"
                  href="#pills-contact"
                  role="tab"
                  aria-controls="pills-contact"
                  aria-selected="false"
                  >upcoming products</a
                >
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
          <div
            class="tab-pane fade show active"
            id="pills-home"
            role="tabpanel"
            aria-labelledby="pills-home-tab"
          >
            <div class="product-slider-init theme1 slick-nav">
              @foreach ($produk as $valProduk)
              <div class="slider-item">
                <div class="card product-card">
                  <div class="card-body p-0">
                    <div class="media flex-column">
                      <div class="product-thumbnail position-relative">
                        <span class="badge badge-danger top-right">New</span>
                        <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">
                          <img class="first-img" src="{{ asset('upload/produk/'.$valProduk->gambar) }}" alt="thumbnail" />
                        </a>
                        <!-- product links -->
                        <ul class="actions d-flex justify-content-center">
                          <li>
                            <a class="action" href="#">
                              <span data-bs-toggle="tooltip" data-placement="bottom" title="add to wishlist" class="icon-heart"></span>
                            </a>
                          </li>
                        </ul>
                      </div>
                      <div class="media-body">
                        <div class="product-desc">
                          <h3 class="title">
                            <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">{{ $valProduk->nama_produk }}</a>
                          </h3>
                          <div class="d-flex align-items-center justify-content-between">
                            <span class="product-price">{{ number_format($valProduk->harga, 2) }}</span>
                            <form action="{{ URL::to('add-to-keranjang') }}" method="POST">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $valProduk->id }}">
                                <input type="hidden" name="qty" value="1">
                                <input type="hidden" name="harga" value="{{ $valProduk->harga }}">
                                <button type="submit" class="pro-btn">
                                  <i class="icon-basket"></i>
                                </button>
                            </form>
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
          <!-- second tab-pane -->
          <div
            class="tab-pane fade"
            id="pills-profile"
            role="tabpanel"
            aria-labelledby="pills-profile-tab"
          >
            <div class="product-slider-init theme1 slick-nav">
              @foreach ($otherProduk as $valProduk)
              <div class="slider-item">
                <div class="card product-card">
                  <div class="card-body p-0">
                    <div class="media flex-column">
                      <div class="product-thumbnail position-relative">
                        <span class="badge badge-success top-right">Sale</span>
                        <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">
                          <img class="first-img" src="{{ asset('upload/produk/'.$valProduk->gambar) }}" alt="thumbnail" />
                        </a>
                        <ul class="actions d-flex justify-content-center">
                          <li>
                            <a class="action" href="#">
                              <span data-bs-toggle="tooltip" data-placement="bottom" title="add to wishlist" class="icon-heart"></span>
                            </a>
                          </li>
                        </ul>
                      </div>
                      <div class="media-body">
                        <div class="product-desc">
                          <h3 class="title">
                            <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">{{ $valProduk->nama_produk }}</a>
                          </h3>
                          <div class="d-flex align-items-center justify-content-between">
                            <span class="product-price">{{ number_format($valProduk->harga, 2) }}</span>
                            <form action="{{ URL::to('add-to-keranjang') }}" method="POST">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $valProduk->id }}">
                                <input type="hidden" name="qty" value="1">
                                <input type="hidden" name="harga" value="{{ $valProduk->harga }}">
                                <button type="submit" class="pro-btn">
                                  <i class="icon-basket"></i>
                                </button>
                            </form>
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
          <!-- third tab-pane -->
          <div
            class="tab-pane fade"
            id="pills-contact"
            role="tabpanel"
            aria-labelledby="pills-contact-tab"
          >
            <div class="product-slider-init theme1 slick-nav">
              @foreach ($produk as $valProduk)
              <div class="slider-item">
                <div class="card product-card">
                  <div class="card-body p-0">
                    <div class="media flex-column">
                      <div class="product-thumbnail position-relative">
                        <span class="badge badge-danger top-right">New</span>
                        <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">
                          <img class="first-img" src="{{ asset('upload/produk/'.$valProduk->gambar) }}" alt="thumbnail" />
                        </a>
                        <!-- product links -->
                        <ul class="actions d-flex justify-content-center">
                          <li>
                            <a class="action" href="#">
                              <span data-bs-toggle="tooltip" data-placement="bottom" title="add to wishlist" class="icon-heart"></span>
                            </a>
                          </li>
                        </ul>
                      </div>
                      <div class="media-body">
                        <div class="product-desc">
                          <h3 class="title">
                            <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">{{ $valProduk->nama_produk }}</a>
                          </h3>
                          <div class="d-flex align-items-center justify-content-between">
                            <span class="product-price">{{ number_format($valProduk->harga, 2) }}</span>
                            <form action="{{ URL::to('add-to-keranjang') }}" method="POST">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $valProduk->id }}">
                                <input type="hidden" name="qty" value="1">
                                <input type="hidden" name="harga" value="{{ $valProduk->harga }}">
                                <button type="submit" class="pro-btn">
                                  <i class="icon-basket"></i>
                                </button>
                            </form>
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
    </div>
  </div>
</section>
<!-- product tab end -->

<!-- featured  slider start-->
<section class="featured-slider theme1 pb-80">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="section-title text-center">
          <h2 class="title pb-3 mb-3">Featured products</h2>
        </div>
      </div>
      <div class="col-12">
        <div class="featured-init slick-nav">
          @foreach($produk->chunk(2) as $chunk)
          <div class="slider-item">
            @foreach($chunk as $valProduk)
            <div class="product-list mb-30">
              <div class="card product-card no-shadow">
                <div class="card-body p-0">
                  <div class="media">
                    <div class="product-thumbnail">
                      <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">
                        <img
                          class="first-img"
                          src="{{ asset('upload/produk/'.$valProduk->gambar) }}"
                          alt="thumbnail"
                        />
                      </a>
                    </div>
                    <div class="media-body">
                      <div class="product-desc">
                        <h3 class="title">
                          <a href="{{ URL::to('produk-detail/'.$valProduk->id) }}">
                            {{ $valProduk->nama_produk }}
                          </a>
                        </h3>
                        <div class="star-rating">
                          <span class="ion-ios-star"></span>
                          <span class="ion-ios-star"></span>
                          <span class="ion-ios-star"></span>
                          <span class="ion-ios-star"></span>
                          <span class="ion-ios-star de-selected"></span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                          <span class="product-price">{{ number_format($valProduk->harga, 2) }}</span>
                          <form action="{{ URL::to('add-to-keranjang') }}" method="POST" style="margin:0;">
                              @csrf
                              <input type="hidden" name="produk_id" value="{{ $valProduk->id }}">
                              <input type="hidden" name="qty" value="1">
                              <input type="hidden" name="harga" value="{{ $valProduk->harga }}">
                              <button type="submit" class="pro-btn">
                                <i class="icon-basket"></i>
                              </button>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
<!-- featured  slider end-->
<!-- blog-section start -->
<section class="blog-section theme1 pb-80">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="section-title text-center">
          <h2 class="title pb-3 mb-3">from our Latest Blogs</h2>
          <p class="text">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
          </p>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="blog-init slick-nav">
          @foreach($blogs as $blog)
          <div class="slider-item">
            <div class="single-blog">
              <a
                class="blog-thumb mb-20 zoom-in d-block overflow-hidden"
                href="{{ URL::to('blog-detail/'.$blog->id) }}"
              >
                <img src="{{ asset('uploads/blog/'.$blog->image) }}" alt="blog-thumb" style="width: 100%; height: 250px; object-fit: cover;" />
              </a>
              <div class="blog-post-content">
                <a
                  class="blog-link theme-color d-inline-block mb-10 text-uppercase"
                  href="{{ URL::to('blog-detail/'.$blog->id) }}"
                  >Blog</a
                >
                <h3 class="title mb-15">
                  <a href="{{ URL::to('blog-detail/'.$blog->id) }}">{{ $blog->title }}</a>
                </h3>
                <h5 class="sub-title">
                  Posted by
                  <a
                    class="theme-color d-inline-block mx-1"
                    href="#"
                    >Admin</a
                  >{{ date('dS M Y', strtotime($blog->created_at)) }}
                </h5>
                <p class="text">{{ Str::limit($blog->description, 100) }}</p>
              </div>
            </div>
          </div>
          @endforeach
          <!-- slider-item end -->
        </div>
      </div>
    </div>
  </div>
</section>
<!-- blog-section end -->

@endsection
