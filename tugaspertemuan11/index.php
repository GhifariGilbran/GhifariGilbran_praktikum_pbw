<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      background: #1a6dff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }

    .login-card {
      background: #fff;
      border-radius: 18px;
      padding: 2.5rem 2.25rem 2rem;
      width: 100%;
      max-width: 420px;
    }

    .login-title {
      font-size: 28px;
      font-weight: 700;
      color: #111;
      text-align: center;
      margin-bottom: 2rem;
    }

    .form-label {
      font-size: 15px;
      font-weight: 500;
      color: #222;
      margin-bottom: 6px;
    }

    .form-control {
      font-size: 15px;
      border: 1.5px solid #ddd;
      border-radius: 8px;
      padding: 12px 14px;
      color: #333;
      background: #fff;
      transition: border-color 0.15s;
    }

    .form-control:focus {
      border-color: #1a6dff;
      box-shadow: 0 0 0 3px rgba(26, 109, 255, 0.12);
    }

    .form-control::placeholder { color: #aaa; }

    .btn-masuk {
      background: #1a6dff;
      color: #fff;
      border: none;
      border-radius: 8px;
      width: 100%;
      padding: 14px;
      font-size: 16px;
      font-weight: 600;
      margin-top: 0.5rem;
      transition: background 0.15s, transform 0.1s;
      cursor: pointer;
    }

    .btn-masuk:hover { background: #0055dd; }
    .btn-masuk:active { transform: scale(0.98); }

    .register-text {
      text-align: center;
      font-size: 14px;
      color: #555;
      margin-top: 1.25rem;
    }

    .register-text a {
      color: #1a6dff;
      font-weight: 500;
      text-decoration: none;
    }

    .register-text a:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <div class="login-card">
    <h1 class="login-title">Login</h1>

    <div class="mb-3">
      <label class="form-label">Username :</label>
      <input type="text" class="form-control" placeholder="Masukkan Username" id="usernameInput">
    </div>

    <div class="mb-3">
      <label class="form-label">Password :</label>
      <input type="password" class="form-control" placeholder="Masukkan Password" id="passwordInput">
    </div>

    <button class="btn-masuk" onclick="handleLogin()">Masuk</button>

    <p class="register-text">Gapunya akun? <a href="#">daftar dulu lah</a></p>
  </div>

  <script>
    function handleLogin() {
      const username = document.getElementById('usernameInput').value.trim();
      const password = document.getElementById('passwordInput').value.trim();

      if (!username || !password) {
        alert('Username dan password wajib diisi!');
        return;
      }

      alert('Login berhasil! Halo, ' + username + '!');
    }
  </script>

</body>
</html>