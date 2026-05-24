<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Glamora Beauty</title>
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar">
    <div class="nav-logo">
      <a href="#home">
       <img src="{{ asset('img/img1.png') }}" alt="Glamora Beauty Logo" class="main-logo">
      </a>
    </div>
    
    <div class="nav-links">
      <a href="#home">Beranda</a>
      <a href="#kategori">Katalog</a>

      <!-- KERANJANG -->
      <a href="/keranjang" class="cart-btn">
        🛒
        <span class="cart-count">0</span>
      </a>
    </div>

    <div class="nav-user">
      <button class="btn-login" onclick="window.location.href='/login'">
        Masuk
      </button>
    </div>
  </nav>

  <!-- ===== HERO ===== -->
  <section id="home" class="hero">
    <div class="hero-eyebrow">
      Glamora Beauty
    </div>

    <h1 class="hero-title">
      Makeup yang <em>merayakan</em><br>
      kulitmu
    </h1>

    <p class="hero-desc">
      Temukan produk yang diformulasikan khusus sesuai jenis kulit,warna kulit, <br>
      dan kebutuhan kulitmu.
    </p>

    <button class="btn-primary" onclick="scrollToKategori()">
      Jelajahi Katalog
    </button>
  </section>

  <!-- ===== KATEGORI ===== -->
  <section id="kategori" class="section">
    <div class="section-title">
      Kategori Unggulan
    </div>
    <div class="section-sub">
      Temukan produk berdasarkan jenis makeup favoritmu
    </div>

    <div class="katalog-grid">

  <a href="{{ url('/Produk/6') }}" class="katalog-card">
    <img src="{{ asset('img/blush.png') }}" class="katalog-icon">
    <div class="katalog-name">Blush On</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/4') }}" class="katalog-card">
    <img src="{{ asset('img/concealer.png') }}" class="katalog-icon">
    <div class="katalog-name">Concealer</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/1') }}" class="katalog-card">
    <img src="{{ asset('img/cushion.png') }}" class="katalog-icon">
    <div class="katalog-name">Cushion</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/7') }}" class="katalog-card">
    <img src="{{ asset('img/eyeshadow.png') }}" class="katalog-icon">
    <div class="katalog-name">Eyeshadow</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/8') }}" class="katalog-card">
    <img src="{{ asset('img/eyeliner.png') }}" class="katalog-icon">
    <div class="katalog-name">Eyeliner</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/2') }}" class="katalog-card">
    <img src="{{ asset('img/foundation.png') }}" class="katalog-icon">
    <div class="katalog-name">Foundation</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/5') }}" class="katalog-card">
    <img src="{{ asset('img/lipstik.png') }}" class="katalog-icon">
    <div class="katalog-name">Lipstick</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/9') }}" class="katalog-card">
    <img src="{{ asset('img/maskara.png') }}" class="katalog-icon">
    <div class="katalog-name">Mascara</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/3') }}" class="katalog-card">
    <img src="{{ asset('img/powder.png') }}" class="katalog-icon">
    <div class="katalog-name">Powder</div>
    <div class="katalog-count">0 Produk</div>
  </a>

  <a href="{{ url('/Produk/10') }}" class="katalog-card">
    <img src="{{ asset('img/setting_spray.png') }}" class="katalog-icon">
    <div class="katalog-name">Setting Spray</div>
    <div class="katalog-count">0 Produk</div>
  </a>
</div>
  </section>

  <script>
    function scrollToKategori()  {
      document.getElementById('kategori').scrollIntoView({
        behavior: 'smooth'
      });
    }
  </script>
  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>