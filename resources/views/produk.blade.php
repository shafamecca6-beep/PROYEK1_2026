<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $katalog->nama_katalog }} — Glamora Beauty</title>
  <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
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
      <span id="nav-nama"></span>

      <button class="btn-logout">
        Keluar
      </button>
    </div>

  </nav>

  <!-- FILTER AREA -->
  <div class="filter-wrap">
    <button class="back-btn" onclick="history.back()">← Kembali ke Katalog</button>

    <div id="kategori-info">
      <h2 class="section-title" id="kat-title"></h2>
      <p class="section-sub"  id="kat-desc"></p>
    </div>

    <!-- JENIS KULIT -->
    <p class="filter-label">JENIS KULIT</p>
    <div class="filter-group" id="fg-jenis">
      <button class="tag" data-group="jenis" data-val="berminyak">Berminyak</button>
      <button class="tag" data-group="jenis" data-val="kering">Kering</button>
      <button class="tag" data-group="jenis" data-val="kombinasi">Kombinasi</button>
      <button class="tag" data-group="jenis" data-val="normal">Normal</button>
      <button class="tag" data-group="jenis" data-val="sensitif">Sensitif</button>
    </div>

    <!-- MASALAH KULIT -->
    <p class="filter-label">MASALAH KULIT</p>
    <div class="filter-group" id="fg-masalah">
      <button class="tag" data-group="masalah" data-val="jerawat">Jerawat</button>
      <button class="tag" data-group="masalah" data-val="pori-pori">Pori-pori besar</button>
      <button class="tag" data-group="masalah" data-val="kusam">Kusam</button>
      <button class="tag" data-group="masalah" data-val="komedo">Komedo</button>
      <button class="tag" data-group="masalah" data-val="warna kulit tidak rata">Warna kulit tidak rata</button>
      <button class="tag" data-group="masalah" data-val="kemerahan">Kemerahan</button>
    </div>

     <!-- WARNA KULIT -->
    <p class="filter-label">WARNA KULIT</p>
    <div class="filter-group" id="fg-warna">
      <button class="tag" data-group="warna" data-val="fair">Fair</button>
      <button class="tag" data-group="warna" data-val="light">Light</button>
      <button class="tag" data-group="warna" data-val="medium">Medium</button>
      <button class="tag" data-group="warna" data-val="tan">Tan</button>
      <button class="tag" data-group="warna" data-val="deep">Deep</button>
    </div>

    <button class="filter-reset" id="reset-btn">Reset semua filter</button>
  </div>

  <!-- ===== HEADER ===== -->

<div class="page-header">

    <h1 class="page-title">
        {{ $katalog->nama_katalog }}
    </h1>

    <p class="page-sub">
        Temukan produk terbaik untuk kulitmu
    </p>

</div>

<!-- ===== PRODUK ===== -->

<section class="product-section">

    @if($produk->count() > 0)

    <div class="product-grid">

        @foreach($produk as $item)

        <div class="product-card">

            <div class="product-img">

                <img src="{{ asset('storage/'.$item->gambar_produk) }}" alt="{{ $item->nama_produk }}">

            </div>

            <div class="product-info">

                <div class="product-brand">
                    {{ $item->brand }}
                </div>

                <div class="product-name">
                    {{ $item->nama_produk }}
                </div>

                <div class="product-price">
                    Rp {{ number_format($item->harga,0,',','.') }}
                </div>

            </div>

        </div>

        @endforeach

    </div>

    @else

    <div class="empty-state">
        Produk belum tersedia.
    </div>

    @endif

</section>

  <div class="toast" id="toast"></div>

  <script src="../js/storage.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/data.js"></script>
  <script src="../js/ui.js"></script>
  <script src="../js/filter.js"></script>
  <script src="../js/produk.js"></script>
</body>
</html>