<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tulis Ulasan — Glamora Beauty</title>
  <link rel="stylesheet" href="{{ asset('css/review.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

  <nav class="navbar">
    <div class="nav-logo">Glamora Beauty</div>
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

  <div class="review-form-wrap">
    <div class="review-form-card">
      <h2 class="review-form-title">Tulis Ulasan</h2>
      <p class="review-form-sub" id="review-produk-info"></p>

      <div class="form-group">
        <label>RATING</label>
        <div class="star-select" id="star-select">
          <span data-val="1">★</span>
          <span data-val="2">★</span>
          <span data-val="3">★</span>
          <span data-val="4">★</span>
          <span data-val="5">★</span>
        </div>
      </div>

      <div class="form-group">
        <label for="review-text">ULASAN KAMU</label>
        <textarea id="review-text" rows="4" placeholder="Ceritakan pengalamanmu dengan produk ini..."></textarea>
      </div>

      <p class="form-error" id="review-error"></p>

      <div class="form-actions">
        <a href="index.html" class="btn-outline btn-sm">Batal</a>
        <button class="btn-primary btn-sm" onclick="submitReview()">Kirim Ulasan</button>
      </div>
    </div>
  </div>

  <div class="toast" id="toast"></div>

  <script src="../js/storage.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/data.js"></script>
  <script src="../js/ui.js"></script>

  </script>
</body>
</html>