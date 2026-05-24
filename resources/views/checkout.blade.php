<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Checkout — Glamora Beauty</title>

  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">

  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>

<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar">

    <div class="nav-logo">
      <a href="/">
        <img src="{{ asset('img/img1.png') }}" 
             alt="Glamora Beauty Logo" 
             class="main-logo">
      </a>
    </div>

    <div class="nav-links">
      <a href="/">Beranda</a>
      <a href="/katalog">Katalog</a>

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

  <!-- ===== CHECKOUT ===== -->
  <div class="checkout-wrap">

    <div class="checkout-layout">

      <!-- ===== FORM KIRI ===== -->
      <div class="checkout-form">

        <!-- INFORMASI PENERIMA -->
        <div class="form-section">

          <h2 class="form-section-title">
            Informasi Penerima
          </h2>

          <div class="form-group">
            <label for="nama-penerima">
              NAMA PENERIMA
            </label>

            <input type="text"
                   id="nama-penerima"
                   placeholder="Nama lengkap">
          </div>

          <div class="form-group">
            <label for="no-hp">
              NOMOR HP
            </label>

            <input type="tel"
                   id="no-hp"
                   placeholder="08xxxxxxxxxx">
          </div>

          <div class="form-group">
            <label for="alamat">
              ALAMAT LENGKAP
            </label>

            <textarea id="alamat"
                      rows="3"
                      placeholder="Jalan, nomor rumah, RT/RW"></textarea>
          </div>

          <div class="form-row">

            <div class="form-group">
              <label for="kota">KOTA</label>

              <input type="text"
                     id="kota"
                     placeholder="Kota anda">
            </div>

            <div class="form-group">
              <label for="kodepos">KODE POS</label>

              <input type="text"
                     id="kodepos"
                     placeholder="12345">
            </div>

          </div>

        </div>

        <!-- METODE PENGIRIMAN -->
        <div class="form-section">

          <h2 class="form-section-title">
            Metode Pengiriman
          </h2>

          <div class="shipping-options" id="shipping-options">

            <label class="shipping-option">

              <input type="radio"
                     name="shipping"
                     value="reguler"
                     checked>

              <div class="shipping-info">
                <span class="shipping-name">
                  Reguler (3–5 hari)
                </span>

                <span class="shipping-price">
                  Rp 15.000
                </span>
              </div>

            </label>

            <label class="shipping-option">

              <input type="radio"
                     name="shipping"
                     value="express">

              <div class="shipping-info">
                <span class="shipping-name">
                  Express (1–2 hari)
                </span>

                <span class="shipping-price">
                  Rp 30.000
                </span>
              </div>

            </label>

            <label class="shipping-option">

              <input type="radio"
                     name="shipping"
                     value="sameday">

              <div class="shipping-info">
                <span class="shipping-name">
                  Same Day
                </span>

                <span class="shipping-price">
                  Rp 50.000
                </span>
              </div>

            </label>

          </div>

        </div>

      </div>

      <!-- ===== RINGKASAN KANAN ===== -->
      <div class="checkout-summary">

        <div class="summary-card">

          <h2 class="summary-title">
            Pesanan Kamu
          </h2>

          <div id="checkout-items" class="checkout-items">
            <!-- Diisi JS -->
          </div>

          <hr class="summary-divider">

          <div class="summary-rows">

            <div class="summary-row">
              <span>Subtotal</span>
              <span id="co-subtotal">Rp 0</span>
            </div>

            <div class="summary-row">
              <span>Ongkos kirim</span>
              <span id="co-ongkir">Rp 0</span>
            </div>

          </div>

          <hr class="summary-divider">

          <div class="summary-total">
            <span>Total</span>
            <span id="co-total">Rp 0</span>
          </div>

          <p class="form-error" id="checkout-error"></p>

          <a href="{{ url('/struk') }}"
             class="btn-primary btn-block"
             id="btn-checkout">
            Konfirmasi Pembelian
          </a>

        </div>

      </div>

    </div>

  </div>

  <!-- ===== TOAST ===== -->
  <div class="toast" id="toast"></div>

  <!-- ===== SCRIPT ===== -->
  <script src="{{ asset('js/storage.js') }}"></script>
  <script src="{{ asset('js/auth.js') }}"></script>
  <script src="{{ asset('js/data.js') }}"></script>
  <script src="{{ asset('js/keranjang.js') }}"></script>
  <script src="{{ asset('js/checkout.js') }}"></script>
  <script src="{{ asset('js/ui.js') }}"></script>

  <script>
    Auth.requireLogin();

    document.getElementById('nav-nama').textContent =
      Storage.getUser().nama;

    Checkout.init();
  </script>

</body>
</html>