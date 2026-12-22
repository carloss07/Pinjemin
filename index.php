<?php
require_once 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['peran'] !== 'admin') {
    header("Location: mahasiswa.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#0b2459" />
  <meta name="description" content="Pinjemin — panel admin inventaris dan peminjaman barang serta ruangan kampus." />
  <title>Pinjemin — Admin Kampus</title>
  <link rel="icon" type="image/png" href="assets/img/favicon.png" />
  <link rel="stylesheet" href="assets/css/styles.css" />
  <link rel="stylesheet" href="assets/css/brand-blue.css" />
</head>
<body>
  <div class="app-shell" id="appShell">
    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
      <a class="brand" href="index.php" aria-label="Pinjemin, ke dashboard">
        <span class="brand-symbol" aria-hidden="true"><img src="assets/img/pinjemin-logo.png" alt="" /></span>
        <span class="brand-copy"><strong>pinjemin<span class="brand-dot">.</span></strong><small>SISTEM PEMINJAMAN KAMPUS</small></span>
      </a>
      <div class="sidebar-label">MENU UTAMA</div>
      <nav class="sidebar-nav" id="sidebarNav">
        <a href="#dashboard" data-page="dashboard" class="nav-link active"><span data-icon="dashboard"></span><span>Dashboard</span></a>
        <a href="users.php" class="nav-link"><span data-icon="users"></span><span>User Management</span></a>
        <a href="#catalog" data-page="catalog" class="nav-link"><span data-icon="catalog"></span><span>Katalog Aset</span></a>
        <a href="#requests" data-page="requests" class="nav-link"><span data-icon="requests"></span><span>Pengajuan</span><span class="nav-count" id="pendingCount">0</span></a>
        <a href="#returns" data-page="returns" class="nav-link"><span data-icon="returns"></span><span>Pengembalian</span></a>
        <a href="#reports" data-page="reports" class="nav-link"><span data-icon="reports"></span><span>Laporan & Statistika</span></a>
      </nav>
      <div class="sidebar-bottom">
        <a href="logout.php" class="nav-link" style="color: #fca5a5; margin-bottom: 8px;">
          <span>Keluar (<?= htmlspecialchars($_SESSION['nama_lengkap']); ?>)</span>
        </a>
        <div class="sidebar-footnote">PINJEMIN © <span id="copyrightYear"></span></div>
      </div>
    </aside>

    <div class="main-frame">
      <button type="button" class="mobile-menu-fab" id="menuToggle" aria-label="Buka atau tutup sidebar" aria-controls="sidebar" aria-expanded="false"><span data-icon="menu"></span><span>Menu</span></button>
      <main id="pageContent" class="page-content" tabindex="-1" aria-live="polite"></main>
      <footer class="app-footer">
        <span>Pinjemin — Sistem Inventaris & Peminjaman Kampus</span>
        <span>Admin: <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></span>
      </footer>
    </div>
  </div>

  <div class="mobile-backdrop" id="mobileBackdrop" hidden></div>
  <div class="modal-layer" id="modalLayer" hidden>
    <div class="modal-backdrop" data-action="close-modal"></div>
    <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <div class="modal-header"><div><div class="eyebrow" id="modalEyebrow">PINJEMIN</div><h2 id="modalTitle">Formulir</h2></div><button type="button" class="icon-button" data-action="close-modal" aria-label="Tutup"><span data-icon="x"></span></button></div>
      <div id="modalBody" class="modal-body"></div>
    </section>
  </div>
  <div id="toastStack" class="toast-stack" aria-live="polite"></div>

  <script src="assets/js/data.js" defer></script>
  <script src="assets/js/utils.js" defer></script>
  <script src="assets/js/pages/dashboard.js" defer></script>
  <script src="assets/js/pages/users.js" defer></script>
  <script src="assets/js/pages/catalog.js" defer></script>
  <script src="assets/js/pages/requests.js" defer></script>
  <script src="assets/js/pages/returns.js" defer></script>
  <script src="assets/js/pages/loan-edit.js" defer></script>
  <script src="assets/js/pages/reports.js" defer></script>
  <script src="assets/js/app.js" defer></script>
</body>
</html>