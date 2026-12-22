<?php
require_once 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['peran'] === 'admin') {
    header("Location: index.php");
    exit;
}

// Buat tabel peminjaman otomatis jika teman kelompok belum membuatnya di db_pinjemin
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_aset VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah INT DEFAULT 1,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    keperluan TEXT,
    status ENUM('Tertunda', 'Disetujui', 'Dipinjam', 'Dikembalikan', 'Ditolak') DEFAULT 'Tertunda',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$user_id = (int)$_SESSION['user_id'];
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
$pesan = "";
$tipe = "";

// Daftar aset yang disinkronkan dengan Katalog Aset Admin
$daftar_aset = [
    ["nama" => "Ruang Seminar Gedung A (Lt. 3)", "kategori" => "Ruangan", "stok" => "Tersedia"],
    ["nama" => "Lab Komputer 2 - PSI", "kategori" => "Ruangan", "stok" => "Tersedia"],
    ["nama" => "Aula Utama Kampus", "kategori" => "Ruangan", "stok" => "Tersedia"],
    ["nama" => "Proyektor Epson EB-X500", "kategori" => "Elektronik", "stok" => "4 Unit"],
    ["nama" => "Kamera Sony Alpha A6400 Kit", "kategori" => "Multimedia", "stok" => "2 Unit"],
    ["nama" => "Sound System Portable + 2 Mic Wireless", "kategori" => "Audio", "stok" => "3 Set"],
    ["nama" => "Kabel HDMI 15 Meter + Converter", "kategori" => "Aksesoris", "stok" => "6 Unit"],
    ["nama" => "Tripod Kamera Takara", "kategori" => "Multimedia", "stok" => "3 Unit"]
];

// 1. Proses Kirim Pengajuan Peminjaman Baru
if (isset($_POST['kirim_pengajuan'])) {
    $aset_raw        = mysqli_real_escape_string($conn, $_POST['nama_aset']);
    $parts           = explode('|', $aset_raw);
    $nama_aset       = $parts[0];
    $kategori        = isset($parts[1]) ? $parts[1] : 'Aset';
    $jumlah          = (int)$_POST['jumlah'];
    $tanggal_pinjam  = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $tanggal_kembali = mysqli_real_escape_string($conn, $_POST['tanggal_kembali']);
    $keperluan       = mysqli_real_escape_string($conn, trim($_POST['keperluan']));

    if ($tanggal_kembali < $tanggal_pinjam) {
        $pesan = "Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.";
        $tipe = "error";
        $tab = "pengajuan";
    } else {
        $sql = "INSERT INTO peminjaman (user_id, nama_aset, kategori, jumlah, tanggal_pinjam, tanggal_kembali, keperluan, status)
                VALUES ($user_id, '$nama_aset', '$kategori', $jumlah, '$tanggal_pinjam', '$tanggal_kembali', '$keperluan', 'Tertunda')";
        if (mysqli_query($conn, $sql)) {
            $pesan = "Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin.";
            $tipe = "success";
            $tab = "pengajuan";
        }
    }
}

// 2. Proses Batalkan Pengajuan (Hanya jika masih Tertunda)
if (isset($_GET['batal'])) {
    $id_batal = (int)$_GET['batal'];
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id = $id_batal AND user_id = $user_id AND status = 'Tertunda'");
    $pesan = "Pengajuan peminjaman berhasil dibatalkan.";
    $tipe = "success";
    $tab = "pengajuan";
}

// 3. Proses Update Profil Mahasiswa
if (isset($_POST['simpan_profil'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $no_hp        = mysqli_real_escape_string($conn, trim($_POST['no_hp']));

    if (mysqli_query($conn, "UPDATE users SET nama_lengkap = '$nama_lengkap', no_hp = '$no_hp' WHERE id = $user_id")) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $pesan = "Informasi profil Anda berhasil diperbarui.";
        $tipe = "success";
        $tab = "profil";
    }
}

// 4. Proses Ubah Kata Sandi Mahasiswa
if (isset($_POST['ubah_password'])) {
    $pass_lama  = $_POST['password_lama'];
    $pass_baru  = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    $q = mysqli_query($conn, "SELECT password FROM users WHERE id = $user_id");
    $u = mysqli_fetch_assoc($q);

    if (!password_verify($pass_lama, $u['password'])) {
        $pesan = "Kata sandi lama tidak sesuai.";
        $tipe = "error";
    } elseif ($pass_baru !== $konfirmasi) {
        $pesan = "Konfirmasi kata sandi baru tidak cocok.";
        $tipe = "error";
    } elseif (strlen($pass_baru) < 6) {
        $pesan = "Kata sandi baru minimal 6 karakter.";
        $tipe = "error";
    } else {
        $hash = password_hash($pass_baru, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hash' WHERE id = $user_id");
        $pesan = "Kata sandi berhasil diperbarui.";
        $tipe = "success";
    }
    $tab = "profil";
}

// Ambil Data Profil & Riwayat Peminjaman Mahasiswa Ini
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));
$riwayat = mysqli_query($conn, "SELECT * FROM peminjaman WHERE user_id = $user_id ORDER BY created_at DESC");

// Hitung Statistik Pribadi Mahasiswa
$stat_total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM peminjaman WHERE user_id = $user_id"))['c'];
$stat_tertunda = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM peminjaman WHERE user_id = $user_id AND status = 'Tertunda'"))['c'];
$stat_acc      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM peminjaman WHERE user_id = $user_id AND status IN ('Disetujui','Dipinjam')"))['c'];
$stat_selesai  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM peminjaman WHERE user_id = $user_id AND status = 'Dikembalikan'"))['c'];

// Data Kalender Bulan Ini
$bulan_ini = date('m');
$tahun_ini = date('Y');
$hari_ini  = (int)date('d');
$jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan_ini, $tahun_ini);
$hari_pertama = (int)date('N', strtotime("$tahun_ini-$bulan_ini-01")); // 1 (Senin) - 7 (Minggu)
$nama_bulan = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
    '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
][$bulan_ini];

// Kumpulkan tanggal yang ada jadwal pinjamnya
$tanggal_terjadwal = [];
$q_cal = mysqli_query($conn, "SELECT tanggal_pinjam, nama_aset, status FROM peminjaman WHERE user_id = $user_id AND MONTH(tanggal_pinjam) = '$bulan_ini' AND YEAR(tanggal_pinjam) = '$tahun_ini'");
while ($c = mysqli_fetch_assoc($q_cal)) {
    $tgl = (int)date('d', strtotime($c['tanggal_pinjam']));
    $tanggal_terjadwal[$tgl][] = $c;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0b2459" />
  <title>Portal Mahasiswa — Pinjemin</title>
  <link rel="icon" type="image/png" href="assets/img/favicon.png" />
  <link rel="stylesheet" href="assets/css/styles.css" />
  <link rel="stylesheet" href="assets/css/brand-blue.css" />
  <style>
    .hero-mhs {
      background: linear-gradient(135deg, #0b2459 0%, #1d63dc 100%);
      color: #fff;
      border-radius: 16px;
      padding: 26px 30px;
      margin-bottom: 22px;
      box-shadow: 0 8px 24px rgba(11, 36, 89, 0.12);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
      gap: 16px;
      margin-bottom: 22px;
    }
    .stat-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 18px 20px;
      box-shadow: 0 2px 8px rgba(11,36,89,0.04);
    }
    .stat-card small { color: #64748b; font-size: 12.5px; font-weight: 600; display: block; margin-bottom: 6px; }
    .stat-card strong { font-size: 26px; color: #0b2459; font-weight: 800; }
    .grid-dash {
      display: grid;
      grid-template-columns: 1.3fr 1fr;
      gap: 20px;
    }
    .grid-2 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
      gap: 20px;
    }
    @media (max-width: 900px) {
      .grid-dash { grid-template-columns: 1fr; }
    }
    .card-box {
      background: #fff;
      border-radius: 14px;
      padding: 22px 24px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 2px 10px rgba(11, 36, 89, 0.05);
      margin-bottom: 20px;
    }
    .card-box h3 {
      margin: 0 0 16px 0;
      font-size: 16px;
      color: #0b2459;
      border-bottom: 1px solid #f1f5f9;
      padding-bottom: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    /* Kalender */
    .cal-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 6px;
      text-align: center;
    }
    .cal-head {
      font-size: 11px;
      font-weight: 700;
      color: #64748b;
      padding: 6px 0;
    }
    .cal-day {
      padding: 9px 4px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      background: #f8fafc;
      color: #334155;
      position: relative;
    }
    .cal-day.today {
      background: #1d63dc;
      color: #fff;
      font-weight: 800;
    }
    .cal-day.has-event {
      border: 2px solid #1d63dc;
      background: #eff6ff;
      color: #0b2459;
    }
    .cal-day.today.has-event {
      background: #0b2459;
      color: #fff;
    }
    .cal-dot {
      width: 5px;
      height: 5px;
      background: #f59e0b;
      border-radius: 50%;
      margin: 3px auto 0;
    }
    /* Info Profil Read-only */
    .info-list { list-style: none; padding: 0; margin: 0; }
    .info-list li {
      display: flex;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid #f1f5f9;
      font-size: 14px;
    }
    .info-list li:last-child { border-bottom: none; }
    .info-label { color: #64748b; font-weight: 500; }
    .info-val { color: #0f172a; font-weight: 700; text-align: right; }
    /* Form & Tabel */
    .form-group { margin-bottom: 14px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 5px; }
    .input-ctrl { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit; box-sizing: border-box; }
    .btn-primary-custom { background: #1d63dc; color: #fff; border: none; padding: 11px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block; text-align: center; }
    .btn-primary-custom:hover { background: #0b2459; }
    .data-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .data-table th, .data-table td { padding: 11px 10px; text-align: left; border-bottom: 1px solid #e2e8f0; }
    .data-table th { background: #f8fafc; color: #475569; font-weight: 600; }
    .badge-status { padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .st-tertunda { background: #fef3c7; color: #b45309; }
    .st-acc { background: #dcfce7; color: #15803d; }
    .st-tolak { background: #fee2e2; color: #b91c1c; }
    .st-selesai { background: #e0f2fe; color: #0369a1; }
    .alert-box { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; font-weight: 500; }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
  </style>
</head>
<body>
  <div class="app-shell">
    <!-- Sidebar Mahasiswa -->
    <aside class="sidebar">
      <a class="brand" href="mahasiswa.php?tab=dashboard">
        <span class="brand-symbol"><img src="assets/img/pinjemin-logo.png" alt="" /></span>
        <span class="brand-copy"><strong>pinjemin<span class="brand-dot">.</span></strong><small>PORTAL MAHASISWA</small></span>
      </a>
      <div class="sidebar-label">MENU MAHASISWA</div>
      <nav class="sidebar-nav">
        <a href="mahasiswa.php?tab=dashboard" class="nav-link <?= $tab === 'dashboard' ? 'active' : ''; ?>"><span>Dashboard</span></a>
        <a href="mahasiswa.php?tab=pengajuan" class="nav-link <?= $tab === 'pengajuan' ? 'active' : ''; ?>"><span>Pengajuan Peminjaman</span></a>
        <a href="mahasiswa.php?tab=profil" class="nav-link <?= $tab === 'profil' ? 'active' : ''; ?>"><span>Profil Saya</span></a>
      </nav>
      <div class="sidebar-bottom">
        <a href="logout.php" class="nav-link" style="color: #fca5a5; margin-bottom: 8px;">
          <span>Keluar (<?= htmlspecialchars($profil['nama_lengkap']); ?>)</span>
        </a>
        <div class="sidebar-footnote">PINJEMIN © 2026</div>
      </div>
    </aside>

    <div class="main-frame">
      <main class="page-content">
        <?php if ($pesan): ?>
          <div class="alert-box <?= $tipe === 'success' ? 'alert-success' : 'alert-error'; ?>">
            <?= htmlspecialchars($pesan); ?>
          </div>
        <?php endif; ?>

        <!-- ========================================================= -->
        <!-- TAB 1: DASHBOARD MAHASISWA (INFO, KALENDER & STATUS)      -->
        <!-- ========================================================= -->
        <?php if ($tab === 'dashboard'): ?>
          <div class="hero-mhs">
            <div>
              <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color: #93c5fd; margin-bottom: 6px;">PORTAL PEMINJAM MAHASISWA</div>
              <h1 style="margin: 0 0 6px 0; font-size: 24px;">Selamat Datang, <?= htmlspecialchars($profil['nama_lengkap']); ?>!</h1>
              <p style="margin: 0; font-size: 13.5px; color: #e2e8f0;">
                Pantau jadwal peminjaman aset kampus dan status pengajuan Anda di sini.
              </p>
            </div>
            <a href="mahasiswa.php?tab=pengajuan" class="btn-primary-custom" style="width:auto; background:#fff; color:#0b2459;">+ Ajukan Peminjaman</a>
          </div>

          <!-- Ringkasan Angka Pribadi -->
          <div class="stats-grid">
            <div class="stat-card">
              <small>Total Pengajuan Saya</small>
              <strong><?= $stat_total; ?></strong>
            </div>
            <div class="stat-card">
              <small>Menunggu Persetujuan</small>
              <strong style="color:#d97706;"><?= $stat_tertunda; ?></strong>
            </div>
            <div class="stat-card">
              <small>Disetujui / Aktif Dipinjam</small>
              <strong style="color:#16a34a;"><?= $stat_acc; ?></strong>
            </div>
            <div class="stat-card">
              <small>Selesai Dikembalikan</small>
              <strong style="color:#0284c7;"><?= $stat_selesai; ?></strong>
            </div>
          </div>

          <div class="grid-dash">
            <!-- Pengajuan Terakhir Mahasiswa -->
            <div class="card-box">
              <h3>
                <span>Status Pengajuan Saya</span>
                <a href="mahasiswa.php?tab=pengajuan" style="font-size:12px; color:#1d63dc; text-decoration:none;">Lihat Semua →</a>
              </h3>
              <div style="overflow-x:auto;">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Aset / Ruangan</th>
                      <th>Tanggal Pinjam</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (mysqli_num_rows($riwayat) > 0): ?>
                      <?php $no = 0; while ($r = mysqli_fetch_assoc($riwayat)): if ($no++ >= 5) break; ?>
                        <tr>
                          <td>
                            <strong><?= htmlspecialchars($r['nama_aset']); ?></strong><br>
                            <small style="color:#64748b;"><?= htmlspecialchars($r['kategori']); ?> • <?= $r['jumlah']; ?> unit</small>
                          </td>
                          <td><?= date('d M Y', strtotime($r['tanggal_pinjam'])); ?></td>
                          <td>
                            <?php
                              $cls = 'st-tertunda';
                              if ($r['status'] === 'Disetujui' || $r['status'] === 'Dipinjam') $cls = 'st-acc';
                              elseif ($r['status'] === 'Ditolak') $cls = 'st-tolak';
                              elseif ($r['status'] === 'Dikembalikan') $cls = 'st-selesai';
                            ?>
                            <span class="badge-status <?= $cls; ?>"><?= htmlspecialchars($r['status']); ?></span>
                          </td>
                        </tr>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <tr><td colspan="3" style="text-align:center; padding:24px; color:#64748b;">Anda belum memiliki riwayat pengajuan peminjaman.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Kalender Peminjaman Bulan Ini -->
            <div class="card-box">
              <h3>
                <span>Kalender Jadwal</span>
                <span style="font-size:13px; color:#1d63dc;"><?= $nama_bulan . ' ' . $tahun_ini; ?></span>
              </h3>
              <div class="cal-grid">
                <div class="cal-head">Sen</div><div class="cal-head">Sel</div><div class="cal-head">Rab</div>
                <div class="cal-head">Kam</div><div class="cal-head">Jum</div><div class="cal-head">Sab</div><div class="cal-head">Min</div>

                <?php for ($i = 1; $i < $hari_pertama; $i++): ?>
                  <div></div>
                <?php endfor; ?>

                <?php for ($tgl = 1; $tgl <= $jumlah_hari; $tgl++): 
                  $is_today = ($tgl === $hari_ini);
                  $has_ev   = isset($tanggal_terjadwal[$tgl]);
                ?>
                  <div class="cal-day <?= $is_today ? 'today' : ''; ?> <?= $has_ev ? 'has-event' : ''; ?>" title="<?= $has_ev ? count($tanggal_terjadwal[$tgl]) . ' jadwal peminjaman' : ''; ?>">
                    <?= $tgl; ?>
                    <?php if ($has_ev): ?><div class="cal-dot"></div><?php endif; ?>
                  </div>
                <?php endfor; ?>
              </div>
              <div style="margin-top:14px; font-size:12px; color:#64748b; display:flex; gap:14px;">
                <span><strong style="color:#1d63dc;">■</strong> Hari Ini</span>
                <span><strong style="color:#f59e0b;">●</strong> Tanggal Pinjam Anda</span>
              </div>
            </div>
          </div>

        <!-- ========================================================= -->
        <!-- TAB 2: FORM PENGAJUAN PEMINJAMAN & RIWAYAT LENGKAP        -->
        <!-- ========================================================= -->
        <?php elseif ($tab === 'pengajuan'): ?>
          <div style="margin-bottom:18px;">
            <div style="font-size:12px; font-weight:700; color:#1d63dc;">LAYANAN PEMINJAMAN</div>
            <h1 style="margin:4px 0; font-size:24px; color:#0b2459;">Pengajuan Peminjaman Aset</h1>
            <p style="margin:0; font-size:14px; color:#64748b;">Pilih ruangan atau peralatan kampus yang ingin Anda ajukan.</p>
          </div>

          <div class="grid-dash">
            <!-- Form Pengajuan Baru -->
            <div class="card-box">
              <h3>Formulir Pengajuan Baru</h3>
              <form method="POST">
                <div class="form-group">
                  <label>Pilih Aset / Ruangan Kampus</label>
                  <select name="nama_aset" class="input-ctrl" required>
                    <option value="">-- Pilih Aset / Ruangan --</option>
                    <?php foreach ($daftar_aset as $aset): ?>
                      <option value="<?= htmlspecialchars($aset['nama'] . '|' . $aset['kategori']); ?>">
                        [<?= $aset['kategori']; ?>] <?= $aset['nama']; ?> (<?= $aset['stok']; ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div style="display:flex; gap:12px;">
                  <div class="form-group" style="flex:1;">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="input-ctrl" min="<?= date('Y-m-d'); ?>" required />
                  </div>
                  <div class="form-group" style="flex:1;">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="input-ctrl" min="<?= date('Y-m-d'); ?>" required />
                  </div>
                </div>

                <div class="form-group">
                  <label>Jumlah Unit / Ruangan</label>
                  <input type="number" name="jumlah" class="input-ctrl" value="1" min="1" max="10" required />
                </div>

                <div class="form-group">
                  <label>Keperluan / Nama Kegiatan</label>
                  <textarea name="keperluan" class="input-ctrl" rows="3" placeholder="Contoh: Rapat koordinasi UKM / Praktikum kelompok..." required></textarea>
                </div>

                <button type="submit" name="kirim_pengajuan" class="btn-primary-custom">Kirim Pengajuan Peminjaman</button>
              </form>
            </div>

            <!-- Tabel Riwayat Pengajuan -->
            <div class="card-box">
              <h3>Daftar Pengajuan Saya</h3>
              <div style="overflow-x:auto;">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Aset / Ruangan</th>
                      <th>Jadwal</th>
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $riwayat_all = mysqli_query($conn, "SELECT * FROM peminjaman WHERE user_id = $user_id ORDER BY created_at DESC");
                    if (mysqli_num_rows($riwayat_all) > 0):
                      while ($row = mysqli_fetch_assoc($riwayat_all)):
                        $cls = 'st-tertunda';
                        if ($row['status'] === 'Disetujui' || $row['status'] === 'Dipinjam') $cls = 'st-acc';
                        elseif ($row['status'] === 'Ditolak') $cls = 'st-tolak';
                        elseif ($row['status'] === 'Dikembalikan') $cls = 'st-selesai';
                    ?>
                      <tr>
                        <td>
                          <strong><?= htmlspecialchars($row['nama_aset']); ?></strong>
                          <div style="font-size:12px; color:#64748b;"><?= htmlspecialchars($row['keperluan']); ?></div>
                        </td>
                        <td style="white-space:nowrap; font-size:12.5px;">
                          <?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?> s/d<br>
                          <?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?>
                        </td>
                        <td><span class="badge-status <?= $cls; ?>"><?= htmlspecialchars($row['status']); ?></span></td>
                        <td>
                          <?php if ($row['status'] === 'Tertunda'): ?>
                            <a href="mahasiswa.php?tab=pengajuan&batal=<?= $row['id']; ?>" style="color:#b91c1c; font-size:12px; font-weight:600; text-decoration:none;" onclick="return confirm('Batalkan pengajuan ini?');">Batalkan</a>
                          <?php else: ?>
                            <span style="color:#94a3b8; font-size:12px;">-</span>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endwhile; else: ?>
                      <tr><td colspan="4" style="text-align:center; padding:24px; color:#64748b;">Belum ada pengajuan yang dibuat.</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        <!-- ========================================================= -->
        <!-- TAB 3: PROFIL SAYA (KOTAK INFO READ-ONLY + KOTAK UBAH)    -->
        <!-- ========================================================= -->
        <?php elseif ($tab === 'profil'): ?>
          <div style="margin-bottom:18px;">
            <div style="font-size:12px; font-weight:700; color:#1d63dc;">PENGATURAN AKUN</div>
            <h1 style="margin:4px 0; font-size:24px; color:#0b2459;">Profil Mahasiswa</h1>
            <p style="margin:0; font-size:14px; color:#64748b;">Informasi identitas akun dan pembaruan data pribadi Anda.</p>
          </div>

          <div class="grid-2">
            <!-- BOX 1: Hanya Tampilkan Informasi Profil (Read-Only) -->
            <div class="card-box">
              <h3>Informasi Identitas Mahasiswa</h3>
              <ul class="info-list">
                <li>
                  <span class="info-label">Nomor Induk Mahasiswa (NIM)</span>
                  <span class="info-val"><?= htmlspecialchars($profil['nim_nip']); ?></span>
                </li>
                <li>
                  <span class="info-label">Nama Lengkap</span>
                  <span class="info-val"><?= htmlspecialchars($profil['nama_lengkap']); ?></span>
                </li>
                <li>
                  <span class="info-label">Email Kampus</span>
                  <span class="info-val"><?= htmlspecialchars($profil['email']); ?></span>
                </li>
                <li>
                  <span class="info-label">Nomor WhatsApp / HP</span>
                  <span class="info-val"><?= htmlspecialchars($profil['no_hp'] ?? '-'); ?></span>
                </li>
                <li>
                  <span class="info-label">Peran Akun</span>
                  <span class="info-val"><?= ucfirst($profil['peran']); ?></span>
                </li>
                <li>
                  <span class="info-label">Status Akun</span>
                  <span class="info-val" style="color:#16a34a;"><?= ucfirst($profil['status_akun']); ?></span>
                </li>
                <li>
                  <span class="info-label">Terdaftar Sejak</span>
                  <span class="info-val"><?= date('d M Y', strtotime($profil['created_at'])); ?></span>
                </li>
              </ul>
            </div>

            <!-- BOX 2: Box Terpisah Khusus Ubah Informasi & Kata Sandi -->
            <div>
              <div class="card-box">
                <h3>Ubah Informasi Pribadi</h3>
                <form method="POST">
                  <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="input-ctrl" value="<?= htmlspecialchars($profil['nama_lengkap']); ?>" required />
                  </div>
                  <div class="form-group">
                    <label>Nomor WhatsApp / HP</label>
                    <input type="text" name="no_hp" class="input-ctrl" value="<?= htmlspecialchars($profil['no_hp'] ?? ''); ?>" required />
                  </div>
                  <button type="submit" name="simpan_profil" class="btn-primary-custom">Simpan Perubahan Data</button>
                </form>
              </div>

              <div class="card-box">
                <h3>Ubah Kata Sandi</h3>
                <form method="POST">
                  <div class="form-group">
                    <label>Kata Sandi Lama</label>
                    <input type="password" name="password_lama" class="input-ctrl" placeholder="Masukkan sandi saat ini" required />
                  </div>
                  <div class="form-group">
                    <label>Kata Sandi Baru</label>
                    <input type="password" name="password_baru" class="input-ctrl" placeholder="Minimal 6 karakter" required />
                  </div>
                  <div class="form-group">
                    <label>Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="konfirmasi_password" class="input-ctrl" placeholder="Ulangi sandi baru" required />
                  </div>
                  <button type="submit" name="ubah_password" class="btn-primary-custom" style="background: #0b2459;">Perbarui Kata Sandi</button>
                </form>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </main>

      <footer class="app-footer">
        <span>Pinjemin — Sistem Inventaris & Peminjaman Kampus</span>
        <span>Portal Mahasiswa • <?= htmlspecialchars($profil['nama_lengkap']); ?></span>
      </footer>
    </div>
  </div>
</body>
</html>