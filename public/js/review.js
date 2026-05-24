 Auth.requireLogin();
    const user  = Storage.getUser();
    const struk = Storage.getStruk();
    document.getElementById('nav-nama').textContent = user.nama;

    if (!struk) window.location.href = 'index.html';

    document.getElementById('review-produk-info').textContent =
      'Produk: ' + struk.produk.name;

    // Rating bintang
    let rating = 0;
    document.querySelectorAll('#star-select span').forEach(star => {
      star.addEventListener('click', () => {
        rating = parseInt(star.dataset.val);
        document.querySelectorAll('#star-select span').forEach((s, i) => {
          s.classList.toggle('on', i < rating);
        });
      });
    });

    function submitReview() {
      const text = document.getElementById('review-text').value.trim();
      if (!rating) {
        document.getElementById('review-error').textContent = 'Pilih rating bintang dulu ya!';
        return;
      }
      if (!text) {
        document.getElementById('review-error').textContent = 'Tulis ulasanmu dulu ya!';
        return;
      }

      Data.addReview({
        produkId : struk.produk.id,
        nama     : user.nama,
        rating   : rating,
        text     : text,
        tgl      : new Date().toLocaleDateString('id-ID', {
          day: 'numeric', month: 'long', year: 'numeric'
        })
      });

      UI.showToast('Ulasan berhasil dikirim! Terima kasih 💕');
      setTimeout(() => window.location.href = 'index.html', 1500);
    }