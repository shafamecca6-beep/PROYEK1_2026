<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang — Glamora Beauty</title>
  <link rel="stylesheet" href="../css/keranjang.css">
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
      <button class="btn-logout" onclick="Auth.logout()">Keluar</button>
    </div>
  </nav>

  <div class="cart-wrap">
    <div class="cart-header">
      <button class="back-btn" onclick="history.back()">← Kembali</button>
      <h1 class="section-title">Keranjang Belanja</h1>
    </div>

    <!-- Keranjang kosong -->
    <div id="empty-cart" style="display:none" class="empty-cart">
      <div class="empty-cart-icon">🛒</div>
      <p class="empty-cart-title">Keranjangmu masih kosong</p>
      <p class="empty-cart-sub">Yuk temukan produk yang cocok untuk kulitmu!</p>
      <a href="welcome.blade.php" class="btn-primary">Jelajahi Katalog</a>
    </div>

    <!-- Isi keranjang -->
    <div id="cart-content">
      <div class="cart-layout">

        <!-- Daftar item -->
        <div class="cart-items" id="cart-items">
          <!-- Diisi oleh JS -->
        </div>

        <!-- Ringkasan belanja -->
        <div class="cart-summary">
          <div class="summary-card">
            <h2 class="summary-title">Ringkasan Belanja</h2>

            <div class="summary-rows" id="summary-rows">
              <!-- Diisi oleh JS -->
            </div>

            <hr class="summary-divider">

            <div class="summary-total">
              <span>Total</span>
              <span id="summary-total">Rp 0</span>
            </div>

            <a href="{{ url('/checkout') }}" class="btn-primary btn-block" id="btn-checkout">
              Lanjut ke Checkout
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="toast" id="toast"></div>

  <script src="../js/storage.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/data.js"></script>
  <script src="../js/keranjang.js"></script>
  <script src="../js/ui.js"></script>
  <script>
    Auth.requireLogin();
    document.getElementById('nav-nama').textContent = Storage.getUser().nama;
    Cart.renderPage();
  </script>
</body>
</html>