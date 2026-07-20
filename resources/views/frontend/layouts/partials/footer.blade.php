<!-- footer strat -->
<footer class="bg-light theme1 position-relative">
  <!-- footer bottom start -->
  <div class="footer-bottom pt-80 pb-30">
    <div class="container">
      <div class="row">
        <div class="col-12 col-sm-6 col-lg-4 mb-30">
          <div class="footer-widget mx-w-400">
            <div class="footer-logo mb-25">
              <a href="{{ URL::to('/') }}">
                <img src="{{ asset('rendyparfume.png') }}" alt="footer logo" style="max-height: 35px;" />
              </a>
            </div>
            <p class="text mb-30">
              Menyediakan berbagai macam parfum berkualitas dengan harga terjangkau.
            </p>

            <div class="social-network">
              <ul class="d-flex">
                <li>
                  <a href="#" target="_blank"
                    ><span class="icon-social-facebook"></span
                  ></a>
                </li>
                <li>
                  <a href="#" target="_blank"
                    ><span class="icon-social-twitter"></span
                  ></a>
                </li>
                <li>
                  <a href="#" target="_blank"
                    ><span class="icon-social-instagram"></span
                  ></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-2 mb-30">
          <div class="footer-widget">
            <div class="border-bottom cbb1 mb-25">
              <div class="section-title">
                <h2 class="title">Information</h2>
              </div>
            </div>
            <!-- footer-menu start -->
            <ul class="footer-menu">
              <li><a href="#">Tentang Kami</a></li>
              <li><a href="#">Cara Pembayaran</a></li>
              <li><a href="#">Hubungi Kami</a></li>
            </ul>
            <!-- footer-menu end -->
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-2 mb-30">
          <div class="footer-widget">
            <div class="border-bottom cbb1 mb-25">
              <div class="section-title">
                <h2 class="title">Akun</h2>
              </div>
            </div>
            <!-- footer-menu start -->
            <ul class="footer-menu">
              @if(!empty(session('auth_user')))
              <li><a href="{{ URL::to('profil') }}">Profil Saya</a></li>
              <li><a href="{{ URL::to('histori-transaksi') }}">Pesanan Saya</a></li>
              <li><a href="{{ URL::to('logout-user') }}">Logout</a></li>
              @else
              <li><a href="{{ URL::to('login-user') }}">Login / Daftar</a></li>
              @endif
            </ul>
            <!-- footer-menu end -->
          </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 mb-30">
          <div class="footer-widget">
            <div class="border-bottom cbb1 mb-25">
              <div class="section-title">
                <h2 class="title">Newsletter</h2>
              </div>
            </div>
            <p class="text mb-20">
              Dapatkan informasi promo dan produk terbaru dari Rendy Parfume.
            </p>
            <div class="nletter-form mb-35">
              <form
                class="form-inline position-relative"
                action="#"
                method="post"
              >
                <input
                  class="form-control"
                  type="text"
                  placeholder="Alamat Email Anda"
                />
                <button
                  class="btn news-letter-btn text-capitalize"
                  type="button"
                >
                  Daftar
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- footer bottom end -->
  <!-- coppy-right start -->
  <div class="coppy-right bg-dark py-15">
    <div class="container">
      <div class="row">
        <div class="col-12 col-md-6 col-xl-4 order-last order-md-first">
          <div class="text-md-start text-center mt-3 mt-md-0">
            <p>
              Copyright &copy; <a href="{{ URL::to('/') }}">Rendy Parfume</a>.
              All Rights Reserved
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- coppy-right end -->
</footer>
<!-- footer end -->
