<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim_nip      = mysqli_real_escape_string($conn, trim($_POST['nim_nip']));
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $password     = $_POST['password'];
    $konfirmasi   = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi) {
        $error = "Konfirmasi kata sandi tidak cocok.";
    } elseif (strlen($password) < 6) {
        $error = "Kata sandi minimal harus 6 karakter.";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE nim_nip = '$nim_nip' OR email = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "NIM atau Email kampus sudah terdaftar.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (nim_nip, nama_lengkap, email, password, no_hp, peran, status_akun) 
                    VALUES ('$nim_nip', '$nama_lengkap', '$email', '$hashed', '$no_hp', 'mahasiswa', 'aktif')";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Akun Mahasiswa berhasil dibuat! Silakan masuk.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0b2459" />
  <title>Daftar Akun — Pinjemin Kampus</title>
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
    .form-panel { flex: 1; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .login-card { width: 100%; max-width: 450px; background: #ffffff; padding: 34px 36px; border-radius: 18px; box-shadow: 0 10px 30px rgba(11, 36, 89, 0.07); border: 1px solid #e2e8f0; }
    .card-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color: #1d63dc; margin-bottom: 6px; }
    .login-card h2 { font-size: 23px; font-weight: 800; color: #0b2459; margin-bottom: 6px; }
    .login-card .subtitle { font-size: 13px; color: #64748b; margin-bottom: 20px; }
    .alert-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 11px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; }
    .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; padding: 11px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; }
    .row-2 { display: flex; gap: 12px; }
    .form-group { margin-bottom: 14px; flex: 1; }
    .form-group label { display: block; font-size: 12.5px; font-weight: 600; color: #1e293b; margin-bottom: 5px; }
    .form-control { width: 100%; padding: 10px 12px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 14px; font-family: inherit; color: #0f172a; }
    .form-control:focus { outline: none; border-color: #1d63dc; box-shadow: 0 0 0 3px rgba(29, 99, 220, 0.14); }
    .btn-submit { width: 100%; padding: 12px; background: #1d63dc; color: #ffffff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 6px; }
    .btn-submit:hover { background: #0b2459; }
    .bottom-link { text-align: center; margin-top: 18px; font-size: 13px; color: #64748b; }
    .bottom-link a { color: #1d63dc; font-weight: 700; text-decoration: none; }
    .bottom-link a:hover { text-decoration: underline; }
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
        <span class="hero-eyebrow">REGISTRASI MAHASISWA</span>
        <h1>Buat akun untuk mulai meminjam aset kampus.</h1>
        <p>Daftarkan NIM dan email kampus Anda untuk mengajukan peminjaman ruangan maupun peralatan kegiatan.</p>
      </div>
      <div class="brand-footer">PINJEMIN © 2026 • KELOMPOK RAGNAMOK</div>
    </section>

    <section class="form-panel">
      <div class="login-card">
        <div class="card-eyebrow">PENDAFTARAN AKUN BARU</div>
        <h2>Daftar Akun Mahasiswa</h2>
        <p class="subtitle">Akun yang didaftarkan di sini otomatis terdaftar sebagai Mahasiswa.</p>

        <?php if (!empty($error)): ?>
          <div class="alert-error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
          <div class="alert-success">
            <?= htmlspecialchars($success); ?> <a href="login.php" style="font-weight:700; color:#15803d;">Masuk sekarang →</a>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="row-2">
            <div class="form-group">
              <label for="nim_nip">NIM</label>
              <input type="text" id="nim_nip" name="nim_nip" class="form-control" placeholder="2531134" required />
            </div>
            <div class="form-group">
              <label for="no_hp">No. WhatsApp / HP</label>
              <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="0812..." required />
            </div>
          </div>

          <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" placeholder="Nama lengkap sesuai KTM" required />
          </div>

          <div class="form-group">
            <label for="email">Email Kampus</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" required />
          </div>

          <div class="row-2">
            <div class="form-group">
              <label for="password">Kata Sandi</label>
              <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter" required />
            </div>
            <div class="form-group">
              <label for="konfirmasi_password">Ulangi Sandi</label>
              <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" placeholder="Ulangi sandi" required />
            </div>
          </div>

          <button type="submit" class="btn-submit">Daftar Sekarang</button>
        </form>

        <div class="bottom-link">
          Sudah punya akun? <a href="login.php">Masuk ke Pinjemin</a>
        </div>
      </div>
    </section>
  </div>
</body>
</html>