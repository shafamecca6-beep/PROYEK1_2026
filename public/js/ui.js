const UI = (() => {

  // ---- Toast ----
  function showToast(msg, duration = 2800) {
    const el = document.getElementById('toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    setTimeout(() => el.classList.remove('show'), duration);
  }

  // ---- Update badge keranjang di navbar ----
  function updateCartBadge() {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;
    const cart  = Storage.getCart();
    const total = cart.reduce((sum, item) => sum + item.qty, 0);
    badge.textContent  = total;
    badge.style.display = total > 0 ? 'flex' : 'none';
  }

  // ---- Render kartu kategori ----
  function katalogCardHTML(k) {
    const count = Data.getProductsByKategori(k.id).length;
    return `
      <a class="katalog-card" href="produk.html?kat=${k.id}">
        <div class="katalog-icon">${k.icon}</div>
        <div class="katalog-name">${k.name}</div>
        <div class="katalog-count">${count} produk</div>
      </a>`;
  }

  // ---- Render kartu produk ----
  function productCardHTML(p) {
    const tags = [...(p.jenis || []).slice(0,1), ...(p.masalah || []).slice(0,1)];
    return `
      <a class="product-card" href="detail.html?id=${p.id}">
        <div class="product-img">${p.icon}</div>
        <div class="product-info">
          <div class="product-brand">${p.brand}</div>
          <div class="product-name">${p.name}</div>
          <div class="product-tags">
            ${tags.map(t => `<span class="product-tag">${t}</span>`).join('')}
          </div>
          <div class="product-price">Rp ${p.price.toLocaleString('id')}</div>
        </div>
      </a>`;
  }

  // ---- Render kartu review ----
  function reviewCardHTML(r) {
    return `
      <div class="review-card">
        <div class="review-header">
          <span class="review-user">${r.nama}</span>
          <span class="stars">${'★'.repeat(r.rating)}${'☆'.repeat(5 - r.rating)}</span>
        </div>
        <p class="review-text">${r.text}</p>
        <p class="review-date">${r.tgl}</p>
      </div>`;
  }

  return { showToast, updateCartBadge, katalogCardHTML, productCardHTML, reviewCardHTML };

})();