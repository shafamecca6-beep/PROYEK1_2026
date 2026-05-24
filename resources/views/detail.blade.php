<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $produk->name }}</title>

    <link rel="stylesheet" href="{{ asset('css/detail-produk.css') }}">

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
            <span id="nav-nama">
                {{ Auth::user()->name ?? 'User' }}
            </span>

            <button class="btn-logout">
                Keluar
            </button>
        </div>

    </nav>

    <!-- ===== DETAIL PRODUK ===== -->
    <div class="detail-wrap">

        <!-- tombol kembali -->
        <a href="{{ route('produk.index') }}" class="back-btn">
            ← Kembali
        </a>

        <div class="detail-grid">

            <!-- gambar produk -->
            <div class="detail-img">
                <img src="{{ asset('storage/' . $produk->gambar) }}"
                     alt="{{ $produk->name }}">
            </div>

            <!-- detail produk -->
            <div class="detail-info">

                <div class="detail-brand">
                    {{ $produk->brand }}
                </div>

                <div class="detail-name">
                    {{ $produk->name }}
                </div>

                <div class="detail-price">
                    Rp {{ number_format($produk->price, 0, ',', '.') }}
                </div>

                <div class="detail-desc">
                    {{ $produk->desc }}
                </div>

                <!-- TAG -->
                <div class="detail-tags">

                    <span class="detail-tag">
                        {{ $produk->jenis_kulit }}
                    </span>

                    <span class="detail-tag">
                        {{ $produk->warna_kulit }}
                    </span>

                    <span class="detail-tag">
                        {{ $produk->masalah_kulit }}
                    </span>

                </div>

                <!-- QUANTITY -->
                <div class="detail-qty">

                    <button class="qty-btn" onclick="changeQty(-1)">
                        −
                    </button>

                    <span class="qty-num" id="qty-num">
                        1
                    </span>

                    <button class="qty-btn" onclick="changeQty(1)">
                        +
                    </button>

                </div>

                <!-- FORM -->
                <form action="/checkout" method="GET">

                    @csrf

                    <input type="hidden"
                           name="produk_id"
                           value="{{ $produk->id }}">

                    <input type="hidden"
                           name="qty"
                           id="qty-input"
                           value="1">

                    <div class="detail-actions">

                        <a href="{{ url('/checkout') }}"
                           class="btn-primary btn-block"
                           id="btn-checkout">
                            Checkout
                        </a>

                        <a href="{{ url('/keranjang') }}"
                           class="btn-secondary btn-block"
                           id="btn-cart">
                            Simpan ke Keranjang
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script src="{{ asset('js/detail.js') }}"></script>

</body>
</html>