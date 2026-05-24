document.getElementById('nav-nama').textContent = Storage.getUser().nama;

    const struk = Storage.getStruk();
    if (!struk) { window.location.href = 'index.html'; }

    document.getElementById('struk-no').textContent  = 'No. Struk: ' + struk.strukNo;
    document.getElementById('struk-tgl').textContent = struk.tgl;

    document.getElementById('struk-alamat').innerHTML = `
      <p class="struk-penerima">${struk.penerima.nama} &nbsp;·&nbsp; ${struk.penerima.noHp}</p>
      <p class="struk-penerima-alamat">${struk.penerima.alamat}, ${struk.penerima.kota} ${struk.penerima.kodepos}</p>`;

    document.getElementById('struk-items').innerHTML = struk.items.map(item => `
      <div class="struk-item">
        <span class="struk-item-icon">${item.icon}</span>
        <span class="struk-item-name">${item.name}</span>
        <span class="struk-item-qty">×${item.qty}</span>
        <span class="struk-item-price">Rp ${(item.price * item.qty).toLocaleString('id')}</span>
      </div>`).join('');

    document.getElementById('struk-subtotal').textContent     = 'Rp ' + struk.subtotal.toLocaleString('id');
    document.getElementById('struk-ongkir').textContent       = 'Rp ' + struk.ongkir.toLocaleString('id');
    document.getElementById('struk-metode-kirim').textContent = struk.metodePengiriman;
    document.getElementById('struk-total').textContent        = 'Rp ' + struk.total.toLocaleString('id');
