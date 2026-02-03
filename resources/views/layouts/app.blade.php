<!doctype html>
<html lang="en">
   @include('components.header')
  <body class="body-bg">
    <!-- Preloader Start -->
    <!-- <div id="preloader" class="preloader d-none">
      <div class="animation-preloader">
        <div class="spinner"></div>
        <div class="txt-loading">
          <span data-text-preloader="U" class="letters-loading"> U </span>
          <span data-text-preloader="N" class="letters-loading"> N </span>
          <span data-text-preloader="I" class="letters-loading"> I </span>
          <span data-text-preloader="D" class="letters-loading"> D </span>
          <span data-text-preloader="O" class="letters-loading"> O </span>
          <span data-text-preloader="S" class="letters-loading"> S </span>
        </div>
        <p class="text-center">Avanzar es el camino</p>
      </div>
      <div class="loader">
        <div class="row">
          <div class="col-3 loader-section section-left">
            <div class="bg bg-white"></div>
          </div>
          <div class="col-3 loader-section section-left">
            <div class="bg bg-white"></div>
          </div>
          <div class="col-3 loader-section section-right">
            <div class="bg bg-white"></div>
          </div>
          <div class="col-3 loader-section section-right">
            <div class="bg bg-white"></div>
          </div>
        </div>
      </div>
    </div> -->

    <!--<< Mouse Cursor Start >>-->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- Back To Top start -->
    <button id="back-top" class="back-to-top">
      <i class="fa-regular fa-arrow-up"></i>
    </button>

    @include('components.nav')
    <!-- Search Area Start -->
    <div class="search-wrap">
      <div class="search-inner">
        <i class="fas fa-times search-close" id="search-close"></i>
        <div class="search-cell">
          <form method="get">
            <div class="search-field-holder">
              <input
                type="search"
                class="main-search-input"
                placeholder="Search..."
              />
            </div>
          </form>
        </div>
      </div>
    </div>
@yield('content')
    

    <!-- Brand Section Start -->
    <div class="brand-section section-padding fix pt-3 bg-white-gray d-none">
      <div class="container">
        <div class="brand-text">
          <h5>UNIDOS - Vota #3</h5>
        </div>
        <div class="swiper brand-slider">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="brand-image text-center">
                <img
                  src="assets/img/marcas/POLERA MARCA UNIDOS.png"
                  alt="img"
                  style="width: 200px"
                />
              </div>
            </div>
            <div class="swiper-slide">
              <div class="brand-image text-center">
                <img
                  src="assets/img/marcas/BANDERA - TEXTO COLCA+NELSON GALLINATE ALCALDE FULL COLOR.png"
                  alt="img"
                  style="width: 200px"
                />
              </div>
            </div>
            <div class="swiper-slide d-none">
              <div class="brand-image text-center">
                <img
                  src="assets/img/marcas/POLERA ADELANTE - NELSON GALLINATE ALCALDE+COLA DE GALLO.png"
                  alt="img"
                  style="width: 200px"
                />
              </div>
            </div>
            <div class="swiper-slide">
              <div class="brand-image text-center">
                <img
                  src="assets/img/marcas/POLERA ESPALDA SOLO TEXTO COLCA COLOR AMARILLO.png"
                  alt="img"
                  width="200px"
                />
              </div>
            </div>
            <div class="swiper-slide">
              <div class="brand-image text-center">
                <img
                  src="assets/img/marcas/BANDERA -MARCA UNIDOS+NELSON GALLINATE ALCALDE FULL COLOR.png"
                  alt="img"
                  style="width: 200px"
                />
              </div>
            </div>

            <div class="swiper-slide d-none">
              <div class="brand-image text-center">
                <img src="assets/img/brand/06.png" alt="img" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    
    

   
    

  

    <!-- News Section Start -->
    <section class="news-section fix section-padding d-none">
      <div class="container">
        <div class="section-title-area">
          <div class="section-title">
            <h6 class="fadeInUp">Blog & News</h6>
            <h2 class="fadeInUp" data--delay=".3s">
              Latest News & <span>Blog</span>
            </h2>
          </div>
          <a href="news.html" class="theme-btn fadeInUp" data--delay=".5s"
            >See All Blog</a
          >
        </div>
        <div class="row">
          <div class="col-xl-4 col-lg-6 col-md-6 fadeInUp" data--delay=".3s">
            <div class="news-box-items">
              <div class="news-image">
                <img src="assets/img/news/01.jpg" alt="img" />
                <img src="assets/img/news/01.jpg" alt="img" />
              </div>
              <div class="news-content">
                <p>August 17, 2024</p>
                <h3>
                  <a href="news-details.html">The Power of Visual Branding</a>
                </h3>
                <div class="news-btn">
                  <a href="news-details.html" class="link-btn">View Details</a>
                  <a href="news-details.html" class="arrow-icon"
                    ><img src="assets/img/icon/02.svg" alt="img"
                  /></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-6 col-md-6 fadeInUp" data--delay=".5s">
            <div class="news-box-items">
              <div class="news-image">
                <img src="assets/img/news/02.jpg" alt="img" />
                <img src="assets/img/news/02.jpg" alt="img" />
              </div>
              <div class="news-content">
                <p>August 17, 2024</p>
                <h3>
                  <a href="news-details.html">The Power of Visual Branding</a>
                </h3>
                <div class="news-btn">
                  <a href="news-details.html" class="link-btn">View Details</a>
                  <a href="news-details.html" class="arrow-icon"
                    ><img src="assets/img/icon/02.svg" alt="img"
                  /></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-6 col-md-6 fadeInUp" data--delay=".7s">
            <div class="news-box-items">
              <div class="news-image">
                <img src="assets/img/news/03.jpg" alt="img" />
                <img src="assets/img/news/03.jpg" alt="img" />
              </div>
              <div class="news-content">
                <p>August 17, 2024</p>
                <h3>
                  <a href="news-details.html">The Power of Visual Branding</a>
                </h3>
                <div class="news-btn">
                  <a href="news-details.html" class="link-btn">View Details</a>
                  <a href="news-details.html" class="arrow-icon"
                    ><img src="assets/img/icon/02.svg" alt="img"
                  /></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Lets Talk Section Start -->
    <section class="lets-talk-section fix section-padding bg-danger pb-0">
      <div class="container">
        <div class="lets-talk-wrapper">
          <h2 class="fadeInUp" data--delay=".3s">
            Infórmate, participa <br />
            Conoce las última noticias
          </h2>
          <a
            href="#"
            class="theme-btn bg-white text-danger fadeInUp"
            data--delay=".5s"
            >Ver noticias</a
          >
        </div>
      </div>
    </section>

   @include('components.footer')
  </body>
</html>
