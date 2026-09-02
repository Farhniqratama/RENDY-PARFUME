<!-- offcanvas-overlay start -->
<div class="offcanvas-overlay"></div>
<!-- offcanvas-overlay end -->
<!-- offcanvas-mobile-menu start -->
<div id="offcanvas-mobile-menu" class="offcanvas theme1 offcanvas-mobile-menu">
  <div class="inner">
    <div class="border-bottom mb-4 pb-4 text-end">
      <button class="offcanvas-close">×</button>
    </div>
    <div class="offcanvas-head mb-4">
      <nav class="offcanvas-top-nav">
        <ul class="d-flex flex-wrap">
          <li class="my-2 mx-2">
            <a class="search search-toggle" href="javascript:void(0)">
              <i class="icon-magnifier"></i> Search</a>
          </li>
        </ul>
      </nav>
    </div>
    <nav class="offcanvas-menu">
      <ul>
        <li><a href="{{ URL::to('/') }}"><span class="menu-text">Home</span></a></li>
        <li><a href="{{ URL::to('list-produk') }}"><span class="menu-text">Produk</span></a></li>
        <li><a href="{{ URL::to('ai-fragrance-finder') }}"><span class="menu-text" style="color: #233876; font-weight: bold;">✨ AI Fragrance Finder</span></a></li>
        <li>
          <a href="#"><span class="menu-text">Kategori</span></a>
          <ul class="offcanvas-submenu">
            @php $dataCategories = getKategori(); @endphp
            @foreach ($dataCategories as $dc)
            <li><a href="{{ URL::to('produk-by-kategori/'.$dc->id) }}">{{ $dc->nama_kategori }}</a></li>
            @endforeach
          </ul>
        </li>
        @if(!empty(session('auth_user')))
        <li><a href="{{ URL::to('histori-transaksi') }}"><span class="menu-text">Pesanan</span></a></li>
        <li><a href="{{ URL::to('profil') }}"><span class="menu-text">Profil</span></a></li>
        <li><a href="{{ URL::to('logout-user') }}"><span class="menu-text">Logout</span></a></li>
        @else
        <li><a href="{{ URL::to('login-user') }}"><span class="menu-text">Login</span></a></li>
        @endif
      </ul>
    </nav>
  </div>
</div>
<!-- offcanvas-mobile-menu end -->

<!-- OffCanvas Cart Start -->
<div id="offcanvas-cart" class="offcanvas offcanvas-cart theme1">
  <div class="inner">
    <div class="head d-flex flex-wrap justify-content-between">
      <span class="title">Cart</span>
      <button class="offcanvas-close">×</button>
    </div>
    <ul class="minicart-product-list">
        @if(!empty(session('auth_user')))
        @php $dataCartNya = getCart(session('auth_user')['pelanggan_id']); @endphp
        @else
        @php $dataCartNya = []; @endphp
        @endif
        @php $total = 0; @endphp
        @foreach ($dataCartNya as $valCartNya)
        @php $total += $valCartNya->harga * $valCartNya->qty; @endphp
        <li>
            <a href="{{ URL::to('produk-detail/'.$valCartNya->produk_id) }}" class="image"><img src="{{ asset('upload/produk/'.$valCartNya->gambar) }}" alt="Cart product Image"/></a>
            <div class="content">
                <a href="{{ URL::to('produk-detail/'.$valCartNya->produk_id) }}" class="title">{{ $valCartNya->nama_produk }}</a>
                <span class="quantity-price">{{ $valCartNya->qty }} x <span class="amount">{{ number_format($valCartNya->harga, 2) }}</span></span>
                <a href="{{ URL::to('delete-cart/'.$valCartNya->id) }}" class="remove">×</a>
            </div>
        </li>
        @endforeach
    </ul>
    <div class="sub-total d-flex flex-wrap justify-content-between">
      <strong>Subtotal :</strong>
      <span class="amount">{{ number_format($total, 2) }}</span>
    </div>
    <a href="{{ URL::to('cart') }}" class="btn btn-secondary btn--lg d-block d-sm-inline-block me-sm-2">view cart</a>
    <a href="{{ URL::to('checkout') }}" class="btn btn-dark btn--lg d-block d-sm-inline-block mt-4 mt-sm-0">checkout</a>
  </div>
</div>
<!-- OffCanvas Cart End -->

<!-- header start -->
<header>
  <!-- header top start -->
  <div class="header-top theme1 theme-bg py-15">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-sm-6 order-last order-sm-first">
          <div class="d-flex justify-content-center justify-content-sm-start align-items-center">
            <div class="social-network2 modify">
              <ul class="d-flex">
                <li><a href="https://www.facebook.com/" target="_blank"><span class="icon-social-facebook"></span></a></li>
                <li><a href="https://twitter.com/" target="_blank"><span class="icon-social-twitter"></span></a></li>
                <li class="mr-0"><a href="https://www.instagram.com/" target="_blank"><span class="icon-social-instagram"></span></a></li>
              </ul>
            </div>
            <div class="media static-media ms-4 d-flex align-items-center">
              <div class="media-body">
                <div class="phone modify">
                  <a href="tel:(+123)4567890" class="text-white"><i class="icon-call-out me-1"></i> (+123)4567890</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-sm-6">
          <nav class="navbar-top modify pb-2 pb-sm-0 position-relative">
            <ul class="d-flex justify-content-center justify-content-md-end align-items-center">
              <li>
                <a href="#" id="dropdown1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Account <i class="ion ion-ios-arrow-down"></i></a>
                <ul class="topnav-submenu dropdown-menu" aria-labelledby="dropdown1">
                  @if(!empty(session('auth_user')))
                  <li><a href="{{ URL::to('profil') }}">Profil</a></li>
                  <li><a href="{{ URL::to('logout-user') }}">Logout</a></li>
                  @else
                  <li><a href="{{ URL::to('login-user') }}">Login</a></li>
                  @endif
                </ul>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <!-- header top end -->
  <!-- header-middle start -->
  <style>
    .main-menu li {
      white-space: nowrap !important;
    }
    .main-menu li a {
      white-space: nowrap !important;
      display: inline-flex !important;
      align-items: center !important;
      padding-left: 14px !important;
      padding-right: 14px !important;
    }
    .main-menu li a i.ion-ios-arrow-down {
      margin-left: 8px !important;
      font-size: 0.85rem !important;
      vertical-align: middle !important;
      transition: transform 0.25s ease !important;
    }
    .main-menu li:hover > a i.ion-ios-arrow-down {
      transform: rotate(180deg) !important;
    }
    .ai-finder-icon-btn {
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 38px !important;
      height: 38px !important;
      border-radius: 50% !important;
      background: #ebf5ff !important;
      color: #233876 !important;
      transition: all 0.3s ease !important;
      margin-right: 14px !important;
      position: relative !important;
      border: 1.5px solid #233876 !important;
      box-shadow: 0 2px 8px rgba(35, 56, 118, 0.12) !important;
    }
    .ai-finder-icon-btn:hover {
      background: #233876 !important;
      transform: translateY(-2px) scale(1.06) !important;
      box-shadow: 0 5px 15px rgba(35, 56, 118, 0.25) !important;
    }
    .ai-finder-icon-btn svg {
      transition: transform 0.3s ease;
    }
    .ai-finder-icon-btn:hover svg {
      transform: rotate(15deg);
    }
    .ai-finder-icon-btn .ai-dot {
      position: absolute;
      top: -2px;
      right: -2px;
      width: 10px;
      height: 10px;
      background: #1ee0ac;
      border-radius: 50%;
      border: 2px solid #ffffff;
    }
  </style>
  <div id="sticky" class="header-middle theme1 py-15 py-lg-0">
    <div class="container position-relative">
      <div class="row align-items-center">
        <div class="col-6 col-lg-3">
          <div class="logo">
            <a href="{{ URL::to('/') }}"><img src="{{ asset('rendyparfume.png') }}" alt="logo" style="max-height: 40px;"/></a>
          </div>
        </div>
        <div class="col-lg-6 d-none d-lg-block">
          <ul class="main-menu d-flex justify-content-center align-items-center mb-0">
            <li class="active ml-0"><a href="{{ URL::to('/') }}" class="ps-0">Home</a></li>
            <li><a href="{{ URL::to('list-produk') }}">Produk</a></li>
            <li>
              <a href="#">Kategori <i class="ion-ios-arrow-down" style="margin-left: 8px !important;"></i></a>
              <ul class="sub-menu">
                @php $dataCategories = getKategori(); @endphp
                @foreach ($dataCategories as $dc)
                <li><a href="{{ URL::to('produk-by-kategori/'.$dc->id) }}">{{ $dc->nama_kategori }}</a></li>
                @endforeach
              </ul>
            </li>
            @if(!empty(session('auth_user')))
            <li><a href="{{ URL::to('histori-transaksi') }}">Pesanan</a></li>
            @endif
          </ul>
        </div>
        <div class="col-6 col-lg-3">
          <div class="d-flex align-items-center justify-content-end">
            <div class="cart-block-links theme1 d-none d-sm-block">
              <ul class="d-flex align-items-center">
                <!-- AI Fragrance Finder Icon (on the LEFT of search icon) -->
                <li>
                  <a href="{{ URL::to('ai-fragrance-finder') }}" class="ai-finder-icon-btn" title="AI Fragrance Finder - Rekomendasi Parfum Cerdas" data-bs-toggle="tooltip" data-bs-placement="bottom">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M12 2L14.4 8.6L21 11L14.4 13.4L12 20L9.6 13.4L3 11L9.6 8.6L12 2Z" fill="#1EE0AC" stroke="#233876" stroke-width="1.2" stroke-linejoin="round"/>
                      <path d="M19 2L19.8 4.2L22 5L19.8 5.8L19 8L18.2 5.8L16 5L18.2 4.2L19 2Z" fill="#233876"/>
                    </svg>
                    <span class="ai-dot"></span>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0)" class="search search-toggle">
                    <i class="icon-magnifier"></i>
                  </a>
                </li>
                <li class="mr-xl-0 cart-block position-relative">
                  <a class="offcanvas-toggle" href="#offcanvas-cart">
                    <span class="position-relative">
                      <i class="icon-bag"></i>
                      @php
                      $authUser = session('auth_user') ?? null;
                      $pelangganId = $authUser && isset($authUser['pelanggan_id']) ? $authUser['pelanggan_id'] : null;
                      $dataCartNya = $pelangganId ? getCart($pelangganId) ?? [] : [];
                      $cartCount = is_array($dataCartNya) ? count($dataCartNya) : 0;
                      @endphp
                      <span class="badge cbdg1">{{ $cartCount }}</span>
                    </span>
                  </a>
                </li>
              </ul>
            </div>
            <div class="mobile-menu-toggle theme1 d-lg-none d-flex align-items-center">
              <a href="{{ URL::to('ai-fragrance-finder') }}" class="ai-finder-icon-btn me-2" style="width: 34px; height: 34px;" title="AI Finder">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 2L14.4 8.6L21 11L14.4 13.4L12 20L9.6 13.4L3 11L9.6 8.6L12 2Z" fill="#1EE0AC" stroke="#233876" stroke-width="1.2" stroke-linejoin="round"/>
                  <path d="M19 2L19.8 4.2L22 5L19.8 5.8L19 8L18.2 5.8L16 5L18.2 4.2L19 2Z" fill="#233876"/>
                </svg>
                <span class="ai-dot"></span>
              </a>
              <a href="#offcanvas-mobile-menu" class="offcanvas-toggle">
                <svg viewbox="0 0 700 550">
                  <path d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200" id="top"></path>
                  <path d="M300,320 L540,320" id="middle"></path>
                  <path d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190" id="bottom" transform="translate(480, 320) scale(1, -1) translate(-480, -318)"></path>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- header-middle end -->
</header>
<!-- header end -->
