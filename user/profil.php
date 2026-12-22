<?php
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$pesan = "";
$tipe = "";

// Proses Update Profil (Nama & No HP)
if (isset($_POST['simpan_profil'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));

    $update = mysqli_query($conn, "UPDATE users SET nama_lengkap = '$nama_lengkap', no_hp = '$no_hp' WHERE id = $user_id");
    if ($update) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $pesan = "Informasi profil berhasil diperbarui.";
        $tipe = "success";
    }
}

// Proses Ubah Kata Sandi
if (isset($_POST['ubah_password'])) {
    $pass_lama = $_POST['password_lama'];
    $pass_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    $q_user = mysqli_query($conn, "SELECT password FROM users WHERE id = $user_id");
    $data_u = mysqli_fetch_assoc($q_user);

    if (!password_verify($pass_lama, $data_u['password'])) {
        $pesan = "Kata sandi lama tidak sesuai.";
        $tipe = "danger";
    } elseif ($pass_baru !== $konfirmasi) {
        $pesan = "Konfirmasi kata sandi baru tidak cocok.";
        $tipe = "danger";
    } elseif (strlen($pass_baru) < 6) {
        $pesan = "Kata sandi baru minimal 6 karakter.";
        $tipe = "danger";
    } else {
        $hash_baru = password_hash($pass_baru, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hash_baru' WHERE id = $user_id");
        $pesan = "Kata sandi berhasil diubah.";
        $tipe = "success";
    }
}

// Ambil data profil terbaru
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$profil = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Pinjemin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-box-seam me-2"></i>Pinjemin</a>
        <div class="d-flex gap-2">
            <?php if ($_SESSION['peran'] === 'admin'): ?>
                <a href="../admin/users.php" class="btn btn-sm btn-outline-light">Kelola Users</a>
            <?php endif; ?>
            <a href="../auth/logout.php" class="btn btn-sm btn-danger">Keluar</a>
        </div>
    </div>
</nav>

<div class="container my-4" style="max-width: 850px;">
    <h4 class="fw-bold mb-3">Detail & Pengaturan Akun</h4>

    <?php if ($pesan): ?>
        <div class="alert alert-<?= $tipe; ?>"><?= htmlspecialchars($pesan); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Kartu Informasi Profil -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold py-3">Informasi Pribadi</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small text-muted">NIM / NIP (Tidak dapat diubah)</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($profil['nim_nip']); ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Email Kampus</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($profil['email']); ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($profil['nama_lengkap']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor WhatsApp / HP</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($profil['no_hp'] ?? ''); ?>">
                        </div>
                        <button type="submit" name="simpan_profil" class="btn btn-primary w-100">Simpan Profil</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kartu Ubah Password -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold py-3">Keamanan & Kata Sandi</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata Sandi Lama</label>
                            <input type="password" name="password_lama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="konfirmasi_password" class="form-control" required>
                        </div>
                        <button type="submit" name="ubah_password" class="btn btn-dark w-100">Perbarui Kata Sandi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>