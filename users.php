<?php
require_once 'config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['peran'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pesan = "";
$tipe_pesan = "";

// 1. CREATE: Tambah Pengguna Baru
if (isset($_POST['tambah_user'])) {
    $nim_nip      = mysqli_real_escape_string($conn, trim($_POST['nim_nip']));
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $peran        = mysqli_real_escape_string($conn, $_POST['peran']);
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE nim_nip = '$nim_nip' OR email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Gagal: NIM/NIP atau Email sudah terdaftar.";
        $tipe_pesan = "error";
    } else {
        $sql = "INSERT INTO users (nim_nip, nama_lengkap, email, password, no_hp, peran, status_akun) 
                VALUES ('$nim_nip', '$nama_lengkap', '$email', '$password', '$no_hp', '$peran', 'aktif')";
        if (mysqli_query($conn, $sql)) {
            $pesan = "Pengguna baru berhasil ditambahkan ke database.";
            $tipe_pesan = "success";
        }
    }
}

// 2. UPDATE: Edit Profil, Peran, Status Akun & Reset Password
if (isset($_POST['update_user'])) {
    $id           = (int)$_POST['id'];
    $nim_nip      = mysqli_real_escape_string($conn, trim($_POST['nim_nip']));
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $peran        = mysqli_real_escape_string($conn, $_POST['peran']);
    $status_akun  = mysqli_real_escape_string($conn, $_POST['status_akun']);
    $pass_baru    = trim($_POST['password_baru']);

    if (!empty($pass_baru)) {
        $hash = password_hash($pass_baru, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nim_nip='$nim_nip', nama_lengkap='$nama_lengkap', email='$email', 
                no_hp='$no_hp', peran='$peran', status_akun='$status_akun', password='$hash' WHERE id=$id";
    } else {
        $sql = "UPDATE users SET nim_nip='$nim_nip', nama_lengkap='$nama_lengkap', email='$email', 
                no_hp='$no_hp', peran='$peran', status_akun='$status_akun' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        $pesan = "Data profil & status pengguna berhasil diperbarui.";
        $tipe_pesan = "success";
    }
}

// 3. DELETE: Hapus Pengguna
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if ($id_hapus === (int)$_SESSION['user_id']) {
        $pesan = "Tidak dapat menghapus akun sendiri yang sedang login!";
        $tipe_pesan = "error";
    } else {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id_hapus");
        $pesan = "Pengguna berhasil dihapus dari database.";
        $tipe_pesan = "success";
    }
}

// 4. READ: Filter Peran & Pencarian
$filter_peran = isset($_GET['peran']) ? mysqli_real_escape_string($conn, $_GET['peran']) : '';
$cari         = isset($_GET['cari']) ? mysqli_real_escape_string($conn, trim($_GET['cari'])) : '';

$where = "WHERE 1=1";
if ($filter_peran !== '') {
    $where .= " AND peran = '$filter_peran'";
}
if ($cari !== '') {
    $where .= " AND (nama_lengkap LIKE '%$cari%' OR nim_nip LIKE '%$cari%' OR email LIKE '%$cari%')";
}

$users = mysqli_query($conn, "SELECT * FROM users $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0b2459" />
  <title>User Management — Pinjemin</title>
  <link rel="icon" type="image/png" href="assets/img/favicon.png" />
  <link rel="stylesheet" href="assets/css/styles.css" />
  <link rel="stylesheet" href="assets/css/brand-blue.css" />
  <style>
    .crud-card { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 2px 10px rgba(11,36,89,0.06); margin-bottom: 20px; border: 1px solid #e2e8f0; }
    .crud-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
    .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
    .input-ctrl { padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit; }
    .btn-primary-custom { background: #0b2459; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block; }
    .btn-primary-custom:hover { background: #163b8c; }
    .btn-sm-act { padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-view { background: #e0f2fe; color: #0369a1; }
    .btn-edit { background: #fef3c7; color: #b45309; }
    .btn-del  { background: #fee2e2; color: #b91c1c; }
    .badge-pill { padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .bg-admin { background: #dbeafe; color: #1e40af; }
    .bg-mhs   { background: #f1f5f9; color: #334155; }
    .bg-aktif { background: #dcfce7; color: #15803d; }
    .bg-non   { background: #f1f5f9; color: #64748b; }
    .data-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .data-table th, .data-table td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
    .data-table th { background: #f8fafc; color: #475569; font-weight: 600; }
    .alert-box { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; font-weight: 500; }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .form-group { margin-bottom: 12px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #334155; }
    .form-group input, .form-group select { width: 100%; box-sizing: border-box; }
    .modal-php { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.55); z-index: 999; align-items: center; justify-content: center; padding: 16px; }
    .modal-php.open { display: flex; }
    .modal-box { background: #fff; border-radius: 14px; width: 100%; max-width: 460px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
  </style>
</head>
<body>
  <div class="app-shell" id="appShell">
    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
      <a class="brand" href="index.php">
        <span class="brand-symbol"><img src="assets/img/pinjemin-logo.png" alt="" /></span>
        <span class="brand-copy"><strong>pinjemin<span class="brand-dot">.</span></strong><small>SISTEM PEMINJAMAN KAMPUS</small></span>
      </a>
      <div class="sidebar-label">MENU UTAMA</div>
      <nav class="sidebar-nav">
        <a href="index.php#dashboard" class="nav-link"><span>Dashboard</span></a>
        <a href="users.php" class="nav-link active"><span>User Management</span></a>
        <a href="index.php#catalog" class="nav-link"><span>Katalog Aset</span></a>
        <a href="index.php#requests" class="nav-link"><span>Pengajuan</span></a>
        <a href="index.php#returns" class="nav-link"><span>Pengembalian</span></a>
        <a href="index.php#reports" class="nav-link"><span>Laporan & Statistika</span></a>
      </nav>
      <div class="sidebar-bottom">
        <a href="logout.php" class="nav-link" style="color: #fca5a5; margin-bottom: 8px;">
          <span>Keluar (<?= htmlspecialchars($_SESSION['nama_lengkap']); ?>)</span>
        </a>
        <div class="sidebar-footnote">PINJEMIN © 2026</div>
      </div>
    </aside>

    <div class="main-frame">
      <main class="page-content">
        <div class="crud-header">
          <div>
            <div style="font-size:12px; font-weight:700; color:#1d4ed8; letter-spacing:0.05em;">MODUL USER & AUTHENTICATION</div>
            <h1 style="margin:4px 0; font-size:24px; color:#0f172a;">Manajemen Pengguna</h1>
            <p style="margin:0; color:#64748b; font-size:14px;">Kelola akun admin pengelola serta data mahasiswa peminjam.</p>
          </div>
          <button type="button" class="btn-primary-custom" onclick="bukaModal('modalTambah')">+ Tambah Pengguna</button>
        </div>

        <?php if ($pesan): ?>
          <div class="alert-box <?= $tipe_pesan === 'success' ? 'alert-success' : 'alert-error'; ?>">
            <?= htmlspecialchars($pesan); ?>
          </div>
        <?php endif; ?>

        <div class="crud-card">
          <form method="GET" class="filter-bar">
            <input type="text" name="cari" class="input-ctrl" style="flex:1; min-width:200px;" placeholder="Cari nama, NIM/NIP, atau email..." value="<?= htmlspecialchars($cari); ?>">
            <select name="peran" class="input-ctrl">
              <option value="">Semua Peran</option>
              <option value="admin" <?= $filter_peran === 'admin' ? 'selected' : ''; ?>>Admin</option>
              <option value="mahasiswa" <?= $filter_peran === 'mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
            </select>
            <button type="submit" class="btn-primary-custom">Filter / Cari</button>
            <a href="users.php" class="input-ctrl" style="text-decoration:none; color:#334155;">Reset</a>
          </form>

          <div style="overflow-x:auto;">
            <table class="data-table">
              <thead>
                <tr>
                  <th>NIM / NIP</th>
                  <th>Nama Lengkap</th>
                  <th>Email & No. HP</th>
                  <th>Peran</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (mysqli_num_rows($users) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($users)): ?>
                    <tr>
                      <td><strong><?= htmlspecialchars($row['nim_nip']); ?></strong></td>
                      <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                      <td>
                        <div><?= htmlspecialchars($row['email']); ?></div>
                        <small style="color:#64748b;"><?= htmlspecialchars($row['no_hp'] ?? '-'); ?></small>
                      </td>
                      <td>
                        <span class="badge-pill <?= $row['peran'] === 'admin' ? 'bg-admin' : 'bg-mhs'; ?>">
                          <?= ucfirst($row['peran']); ?>
                        </span>
                      </td>
                      <td>
                        <span class="badge-pill <?= $row['status_akun'] === 'aktif' ? 'bg-aktif' : 'bg-non'; ?>">
                          <?= ucfirst($row['status_akun']); ?>
                        </span>
                      </td>
                      <td style="white-space:nowrap;">
                        <button type="button" class="btn-sm-act btn-view" onclick="bukaModal('detail_<?= $row['id']; ?>')">Detail</button>
                        <button type="button" class="btn-sm-act btn-edit" onclick="bukaModal('edit_<?= $row['id']; ?>')">Edit</button>
                        <a href="users.php?hapus=<?= $row['id']; ?>" class="btn-sm-act btn-del" onclick="return confirm('Hapus permanen pengguna <?= htmlspecialchars($row['nama_lengkap']); ?>?');">Hapus</a>
                      </td>
                    </tr>

                    <!-- Modal Detail -->
                    <div class="modal-php" id="detail_<?= $row['id']; ?>">
                      <div class="modal-box">
                        <h3 style="margin-top:0;">Detail Profil Pengguna</h3>
                        <p><strong>NIM / NIP:</strong> <?= htmlspecialchars($row['nim_nip']); ?></p>
                        <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($row['nama_lengkap']); ?></p>
                        <p><strong>Email Kampus:</strong> <?= htmlspecialchars($row['email']); ?></p>
                        <p><strong>No. HP / WA:</strong> <?= htmlspecialchars($row['no_hp'] ?? '-'); ?></p>
                        <p><strong>Peran:</strong> <?= ucfirst($row['peran']); ?></p>
                        <p><strong>Status Akun:</strong> <?= ucfirst($row['status_akun']); ?></p>
                        <p><strong>Terdaftar:</strong> <?= date('d M Y H:i', strtotime($row['created_at'])); ?></p>
                        <div style="text-align:right; margin-top:16px;">
                          <button type="button" class="btn-primary-custom" onclick="tutupModal('detail_<?= $row['id']; ?>')">Tutup</button>
                        </div>
                      </div>
                    </div>

                    <!-- Modal Edit -->
                    <div class="modal-php" id="edit_<?= $row['id']; ?>">
                      <div class="modal-box">
                        <h3 style="margin-top:0;">Edit Profil & Akun</h3>
                        <form method="POST">
                          <input type="hidden" name="id" value="<?= $row['id']; ?>">
                          <div class="form-group">
                            <label>NIM / NIP</label>
                            <input type="text" name="nim_nip" class="input-ctrl" value="<?= htmlspecialchars($row['nim_nip']); ?>" required>
                          </div>
                          <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="input-ctrl" value="<?= htmlspecialchars($row['nama_lengkap']); ?>" required>
                          </div>
                          <div class="form-group">
                            <label>Email Kampus</label>
                            <input type="email" name="email" class="input-ctrl" value="<?= htmlspecialchars($row['email']); ?>" required>
                          </div>
                          <div class="form-group">
                            <label>No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="input-ctrl" value="<?= htmlspecialchars($row['no_hp'] ?? ''); ?>">
                          </div>
                          <div style="display:flex; gap:10px;">
                            <div class="form-group" style="flex:1;">
                              <label>Peran</label>
                              <select name="peran" class="input-ctrl">
                                <option value="mahasiswa" <?= $row['peran'] === 'mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
                                <option value="admin" <?= $row['peran'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                              </select>
                            </div>
                            <div class="form-group" style="flex:1;">
                              <label>Status Akun</label>
                              <select name="status_akun" class="input-ctrl">
                                <option value="aktif" <?= $row['status_akun'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?= $row['status_akun'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Ubah Kata Sandi (Opsional)</label>
                            <input type="password" name="password_baru" class="input-ctrl" placeholder="Kosongkan jika tidak ganti sandi">
                          </div>
                          <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:16px;">
                            <button type="button" class="input-ctrl" onclick="tutupModal('edit_<?= $row['id']; ?>')">Batal</button>
                            <button type="submit" name="update_user" class="btn-primary-custom">Simpan Perubahan</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">Tidak ada data pengguna ditemukan.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
      <footer class="app-footer"><span>Pinjemin — Sistem Inventaris & Peminjaman Kampus</span><span>Terhubung ke MySQL (db_pinjemin)</span></footer>
    </div>
  </div>

  <!-- Modal Tambah -->
  <div class="modal-php" id="modalTambah">
    <div class="modal-box">
      <h3 style="margin-top:0;">Tambah Pengguna Baru</h3>
      <form method="POST">
        <div class="form-group">
          <label>NIM / NIP</label>
          <input type="text" name="nim_nip" class="input-ctrl" required>
        </div>
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama_lengkap" class="input-ctrl" required>
        </div>
        <div class="form-group">
          <label>Email Kampus</label>
          <input type="email" name="email" class="input-ctrl" required>
        </div>
        <div class="form-group">
          <label>No. HP / WhatsApp</label>
          <input type="text" name="no_hp" class="input-ctrl">
        </div>
        <div class="form-group">
          <label>Peran</label>
          <select name="peran" class="input-ctrl">
            <option value="mahasiswa">Mahasiswa</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="form-group">
          <label>Kata Sandi</label>
          <input type="password" name="password" class="input-ctrl" required>
        </div>
        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:16px;">
          <button type="button" class="input-ctrl" onclick="tutupModal('modalTambah')">Batal</button>
          <button type="submit" name="tambah_user" class="btn-primary-custom">Simpan Pengguna</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function bukaModal(id) { document.getElementById(id).classList.add('open'); }
    function tutupModal(id) { document.getElementById(id).classList.remove('open'); }
  </script>
</body>
</html>