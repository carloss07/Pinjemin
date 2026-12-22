<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['peran'] === 'admin') {
        header("Location: index.php");
    } else {
        header("Location: mahasiswa.php");
    }
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $query  = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if ($user['status_akun'] === 'nonaktif') {
            $error = "Akun Anda sedang dinonaktifkan. Hubungi Administrator kampus.";
        } elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['nim_nip']      = $user['nim_nip'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email']        = $user['email'];
            $_SESSION['peran']        = $user['peran'];

            if ($user['peran'] === 'admin') {
                header("Location: index.php");
            } else {
                header("Location: mahasiswa.php");
            }
            exit;
        } else {
            $error = "Kata sandi yang Anda masukkan salah.";
        }
    } else {
        $error = "Email tidak ditemukan. Silakan daftar terlebih dahulu jika belum memiliki akun.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0b2459" />
  <title>Masuk — Pinjemin Kampus</title>
  <link rel="icon" type="image/png" href="assets/img/favicon.png" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif; background-color: #f4f7fb; color: #0f172a; min-height: 100vh; display: flex; }
    .login-wrapper { display: flex; width: 100%; min-height: 100vh; }
    .brand-panel { flex: 1.1; background: linear-gradient(160deg, #0b2459 0%, #10337a 55%, #1d5ed8 100%); color: #ffffff; padding: 48px 56px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden; }
    .brand-panel::after { content: ""; position: absolute; width: 420px; height: 420px; border-radius: 50%; background: rgba(255, 255, 255, 0.04); bottom: -140px; right: -120px; pointer-events: none; }
    .brand-top { display: flex; align-items: center; gap: 14px; }
    .brand-logo-box { width: 46px; height: 46px; background: #1d63dc; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); }
    .brand-logo-box img { width: 28px; height: 28px; object-fit: contain; }
    .brand-title strong { font-size: 22px; font-weight: 800; letter-spacing: -0.02em; display: block; line-height: 1.1; }
    .brand-title strong span { color: #60a5fa; }
    .brand-title small { font-size: 10px; letter-spacing: 0.12em; color: #93c5fd; font-weight: 600; }
    .brand-hero { max-width: 460px; margin: auto 0; }
    .hero-eyebrow { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #93c5fd; background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 999px; margin-bottom: 18px; }
    .brand-hero h1 { font-size: 34px; font-weight: 800; line-height: 1.25; margin-bottom: 16px; letter-spacing: -0.02em; }
    .brand-hero p { font-size: 15px; line-height: 1.6; color: #cbd5e1; }
    .brand-footer { font-size: 12px; color: #94a3b8; letter-spacing: 0.04em; }
    .form-panel { flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px; }
    .login-card { width: 100%; max-width: 420px; background: #ffffff; padding: 40px 36px; border-radius: 18px; box-shadow: 0 10px 30px rgba(11, 36, 89, 0.07); border: 1px solid #e2e8f0; }
    .card-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color: #1d63dc; margin-bottom: 6px; }
    .login-card h2 { font-size: 24px; font-weight: 800; color: #0b2459; margin-bottom: 6px; }
    .login-card .subtitle { font-size: 14px; color: #64748b; margin-bottom: 26px; }
    .alert-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 12px 14px; border-radius: 10px; font-size: 13px; font-weight: 500; margin-bottom: 20px; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 7px; }
    .input-wrap { position: relative; }
    .form-control { width: 100%; padding: 12px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 14px; font-family: inherit; color: #0f172a; }
    .form-control:focus { outline: none; border-color: #1d63dc; box-shadow: 0 0 0 3px rgba(29, 99, 220, 0.14); }
    .toggle-pass { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748b; font-size: 12px; font-weight: 600; cursor: pointer; }
    .btn-submit { width: 100%; padding: 13px; background: #1d63dc; color: #ffffff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 6px; }
    .btn-submit:hover { background: #0b2459; }
    .demo-hint { margin-top: 22px; padding: 12px 14px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; font-size: 12px; color: #475569; line-height: 1.5; }
    .register-link { text-align: center; margin-top: 18px; font-size: 13px; color: #64748b; }
    .register-link a { color: #1d63dc; font-weight: 700; text-decoration: none; }
    .register-link a:hover { text-decoration: underline; }
    @media (max-width: 860px) { .brand-panel { display: none; } }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <section class="brand-panel">
      <div class="brand-top">
        <div class="brand-logo-box"><img src="assets/img/pinjemin-logo.png" alt="Logo Pinjemin" onerror="this.style.display='none'" /></div>
        <div class="brand-title"><strong>pinjemin<span>.</span></strong><small>SISTEM PEMINJAMAN KAMPUS</small></div>
      </div>
      <div class="brand-hero">
        <span class="hero-eyebrow">SISTEM INVENTARIS KAMPUS</span>
        <h1>Semua kebutuhan kampus, lebih mudah dengan Pinjemin.</h1>
        <p>Kelola inventaris aset, pengajuan peminjaman ruangan, dan laporan dalam satu sistem terpusat.</p>
      </div>
      <div class="brand-footer">PINJEMIN © 2026 • KELOMPOK RAGNAMOK</div>
    </section>

    <section class="form-panel">
      <div class="login-card">
        <div class="card-eyebrow">AUTENTIKASI SISTEM</div>
        <h2>Masuk ke Pinjemin</h2>
        <p class="subtitle">Masuk menggunakan akun Mahasiswa atau Administrator.</p>

        <?php if (!empty($error)): ?>
          <div class="alert-error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="form-group">
            <label for="email">Email Kampus</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" required autofocus />
          </div>
          <div class="form-group">
            <label for="password">Kata Sandi</label>
            <div class="input-wrap">
              <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required />
              <button type="button" class="toggle-pass" onclick="togglePassword()">Lihat</button>
            </div>
          </div>
          <button type="submit" class="btn-submit">Masuk Sistem →</button>
        </form>

        <div class="demo-hint">
          <strong>Akun Pengujian:</strong><br>
          Admin: <code>admin@kampus.ac.id</code> | Mahasiswa: <code>alya@kampus.ac.id</code><br>
          Kata Sandi: <code>password</code>
        </div>

        <div class="register-link">
          Belum punya akun mahasiswa? <a href="register.php">Buat Akun Baru</a>
        </div>
      </div>
    </section>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('password');
      const btn = document.querySelector('.toggle-pass');
      input.type = input.type === 'password' ? 'text' : 'password';
      btn.textContent = input.type === 'password' ? 'Lihat' : 'Sembunyi';
    }
  </script>
</body>
</html>