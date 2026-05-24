const Storage = (() => {

  const KEYS = {
    USER     : 'glamora_user',
    USERS    : 'glamora_users',
    PRODUCTS : 'glamora_products',
    KATEGORI : 'glamora_kategori',
    REVIEWS  : 'glamora_reviews',
    CART     : 'glamora_cart',
    STRUK    : 'glamora_struk',
  };

  // ---- Helper ----
  function get(key, fallback = null) {
    try {
      const val = localStorage.getItem(key);
      return val ? JSON.parse(val) : fallback;
    } catch { return fallback; }
  }

  function set(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  // ---- User login session ----
  function getUser()       { return get(KEYS.USER); }
  function saveUser(user)  { set(KEYS.USER, user); }
  function removeUser()    { localStorage.removeItem(KEYS.USER); }

  // ---- Daftar semua user ----
  function getUsers() {
    return get(KEYS.USERS, [
      { username: 'admin', password: 'admin123', nama: 'Administrator' },
      { username: 'user',  password: 'user123',  nama: 'User' },
    ]);
  }
  function saveUsers(users) { set(KEYS.USERS, users); }

  // ---- Produk ----
  function getProducts()         { return get(KEYS.PRODUCTS); }   // null jika belum diinit
  function saveProducts(products){ set(KEYS.PRODUCTS, products); }

  // ---- Kategori ----
  function getKategori()         { return get(KEYS.KATEGORI); }
  function saveKategori(kat)     { set(KEYS.KATEGORI, kat); }

  // ---- Reviews ----
  function getReviews()          { return get(KEYS.REVIEWS, []); }
  function saveReviews(reviews)  { set(KEYS.REVIEWS, reviews); }

  // ---- Keranjang ----
  function getCart()             { return get(KEYS.CART, []); }
  function saveCart(cart)        { set(KEYS.CART, cart); }
  function clearCart()           { localStorage.removeItem(KEYS.CART); }

  // ---- Struk (disimpan setelah checkout berhasil) ----
  function getStruk()            { return get(KEYS.STRUK); }
  function saveStruk(struk)      { set(KEYS.STRUK, struk); }
  function clearStruk()          { localStorage.removeItem(KEYS.STRUK); }

  return {
    getUser, saveUser, removeUser,
    getUsers, saveUsers,
    getProducts, saveProducts,
    getKategori, saveKategori,
    getReviews, saveReviews,
    getCart, saveCart, clearCart,
    getStruk, saveStruk, clearStruk,
  };

})();