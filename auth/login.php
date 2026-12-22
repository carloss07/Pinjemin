<?php
require_once '../config/koneksi.php';

// Jika sudah login, langsung arahkan sesuai peran
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['peran'] === 'admin') {
        header("Location: ../admin/users.php");
    } else {
        header("Location: ../user/profil.php");
    }
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peran    = mysqli_real_escape_string($conn, $_POST['peran']);
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    // Cari user berdasarkan email dan peran yang dipilih
    $query  = "SELECT * FROM users WHERE email = '$email' AND peran = '$peran' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Cek apakah akun dinonaktifkan oleh admin
        if ($user['status_akun'] === 'nonaktif') {
            $error = "Akun Anda telah dinonaktifkan. Silakan hubungi Admin kampus.";
        } 
        // Verifikasi password hash
        elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['nim_nip']      = $user['nim_nip'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email']        = $user['email'];
            $_SESSION['peran']        = $user['peran'];

            if ($user['peran'] === 'admin') {
                header("Location: ../admin/users.php");
            } else {
                header("Location: ../user/profil.php");
            }
            exit;
        } else {
            $error = "Kata sandi yang Anda masukkan salah.";
        }
    } else {
        $error = "Akun dengan email dan jenis peran tersebut tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Pinjemin Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        .brand-icon {
            width: 48px;
            height: 48px;
            background-color: #0d6efd;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="card login-card p-4">
    <div class="card-body">
        <!-- Header Brand -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-dark">Pinjemin</h5>
                <small class="text-muted">Sistem Inventaris & Peminjaman Kampus</small>
            </div>
        </div>

        <h4 class="fw-bold mb-1">Selamat Datang</h4>
        <p class="text-muted small mb-4">Silakan masuk menggunakan akun kampus Anda.</p>

        <!-- Notifikasi Error -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i> <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Jenis Akun</label>
                <select name="peran" class="form-select" required>
                    <option value="mahasiswa" selected>Mahasiswa</option>
                    <option value="admin">Admin / Pengelola</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Email Kampus</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" required>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label fw-semibold small">Kata Sandi</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 mt-2">
                Masuk <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <hr class="my-4">

        <div class="text-center small">
            <span class="text-muted">Belum punya akun mahasiswa?</span>
            <a href="register.php" class="text-decoration-none fw-semibold">Daftar di sini</a>
        </div>
    </div>
</div>

</body>
</html>