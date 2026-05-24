const Auth = (() => {

  function login(username, password) {

    if (!username || !password) {
      return {
        success: false,
        message: 'Username dan password wajib diisi.'
      };
    }

    const users = Storage.getUsers();

    const user = users.find(
      u => u.username === username &&
      u.password === password
    );

    if (!user) {
      return {
        success: false,
        message: 'Username atau password salah.'
      };
    }

    Storage.saveUser(user);

    return {
      success: true,
      user
    };
  }

  function register(nama, username, password) {

    if (!nama || !username || !password) {
      return {
        success: false,
        message: 'Semua field wajib diisi.'
      };
    }

    if (password.length < 6) {
      return {
        success: false,
        message: 'Password minimal 6 karakter.'
      };
    }

    const users = Storage.getUsers();

    if (users.find(u => u.username === username)) {
      return {
        success: false,
        message: 'Username sudah digunakan.'
      };
    }

    users.push({
      nama,
      username,
      password,
      role: 'user'
    });

    Storage.saveUsers(users);

    return {
      success: true
    };
  }

  function logout() {

    Storage.removeUser();

    Storage.clearCart();

    window.location.href = '/login';
  }

 function requireLogin() {

  const user = Storage.getUser();

  // kalau belum login
  if (!user) {

    return null;
  }

  // kalau admin
  if (user.role === 'admin') {

    window.location.href = '/admin-dashboard';
  }

  return user;
}

  function requireAdmin() {

    const user = Storage.getUser();

    if (!user || user.role !== 'admin') {

      window.location.href = '/login';
    }
  }

  return {
    login,
    register,
    logout,
    requireLogin,
    requireAdmin
  };

})();