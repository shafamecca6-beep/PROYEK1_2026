<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Struk Pembelian — Glamora Beauty</title>

  <link rel="stylesheet" href="{{ asset('css/struk.css') }}">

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
      <span id="nav-nama"></span>

      <button class="btn-logout">
        Keluar
      </button>
    </div>

  </nav>

  <!-- STRUK -->
  <div class="struk-wrap">

    <div class="struk-card">

      <div class="struk-check">✓</div>

      <div class="struk-logo">
        Glamora Beauty
      </div>

      <p class="struk-title">
        STRUK PEMBELIAN
      </p>

      <p class="struk-no" id="struk-no"></p>

      <hr class="struk-divider">

      <div class="struk-section-label">
        DIKIRIM KE
      </div>

      <div class="struk-alamat" id="struk-alamat"></div>

      <hr class="struk-divider">

      <div class="struk-section-label">
        PRODUK
      </div>

      <div id="struk-items"></div>

      <hr class="struk-divider">

      <div class="struk-row">
        <span>Subtotal</span>
        <span id="struk-subtotal"></span>
      </div>

      <div class="struk-row">
        <span>Ongkos Kirim</span>
        <span id="struk-ongkir"></span>
      </div>

      <hr class="struk-divider">

      <div class="struk-row total">
        <span>Total</span>
        <span id="struk-total"></span>
      </div>

      <p class="struk-tgl" id="struk-tgl"></p>

      <hr class="struk-divider">

      <p class="struk-msg">
        Terima kasih telah berbelanja di Glamora Beauty
      </p>

      <div class="struk-actions">

        <a href="/" class="btn-outline btn-sm">
          Kembali ke Beranda
        </a>

        <a href="/review" class="btn-primary btn-sm">
          Tulis Ulasan
        </a>

      </div>

    </div>

  </div>

  <script src="{{ asset('js/struk.js') }}"></script>

</body>
</html>