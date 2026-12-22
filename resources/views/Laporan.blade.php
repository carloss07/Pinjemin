<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#0b2459" />
    <meta name="description" content="Pinjemin — panel admin inventaris dan peminjaman barang serta ruangan kampus." />
    <title>Pinjemin — Katalog Aset &amp; Ruangan</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/brand-blue.css') }}" />
</head>

<body>
    <div class="app-shell" id="appShell">
        <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
            <a class="brand" href="#dashboard" aria-label="Pinjemin, ke dashboard">
                <span class="brand-symbol" aria-hidden="true"><img src="{{ asset('img/pinjemin-logo.png') }}"
                        alt="" /></span>
                <span class="brand-copy"><strong>pinjemin<span class="brand-dot">.</span></strong><small>SISTEM
                        PEMINJAMAN KAMPUS</small></span>
            </a>
            <div class="sidebar-label">MENU UTAMA</div>
            <nav class="sidebar-nav" id="sidebarNav">
                <a href="{{ url('/') }}" data-page="dashboard"
                    class="nav-link {{ request()->is('/') ? 'active' : '' }}"><span
                        data-icon="dashboard"></span><span>Dashboard</span></a>
                <a href="{{ url('/Mahasiswa') }}" data-page="users"
                    class="nav-link {{ request()->is('Mahasiswa*') || request()->is('Profil*') ? 'active' : '' }}"><span
                        data-icon="users"></span><span>User Management</span></a>
                <a href="{{ url('/Item') }}" data-page="catalog"
                    class="nav-link {{ request()->is('Item*') || request()->routeIs('items.*') ? 'active' : '' }}"><span
                        data-icon="catalog"></span><span>Katalog Aset</span></a>
                <a href="{{ url('/Pengajuan') }}" data-page="requests"
                    class="nav-link {{ request()->is('Pengajuan*') ? 'active' : '' }}"><span
                        data-icon="requests"></span><span>Pengajuan</span><span class="nav-count"
                        id="pendingCount">{{ $menungguCount ?? ($jumlahPending ?? 0) }}</span></a>
                <a href="{{ url('/Pengembalian') }}" data-page="returns"
                    class="nav-link {{ request()->is('Pengembalian*') ? 'active' : '' }}"><span
                        data-icon="returns"></span><span>Pengembalian</span></a>
                <a href="{{ url('/Laporan') }}" data-page="reports"
                    class="nav-link {{ request()->is('Laporan*') ? 'active' : '' }}"><span
                        data-icon="reports"></span><span>Laporan & Statistika</span></a>
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-footnote">PINJEMIN © 2026 <span id="copyrightYear"></span></div>
            </div>
        </aside>

        <div class="main-frame">
            <button type="button" class="mobile-menu-fab" id="menuToggle" aria-label="Buka atau tutup sidebar"
                aria-controls="sidebar" aria-expanded="false">
                <span data-icon="menu"></span><span>Menu</span>
            </button>

            <main id="pageContent" class="page-content" tabindex="-1" aria-live="polite"
                data-url-data="{{ route('laporan.data') }}" data-url-laporan="{{ route('laporan.list') }}"
                data-url-logo="{{ asset('img/pinjemin-logo.png') }}">

                <div class="page-heading">
                    <div>
                        <div class="eyebrow">ANALITIK</div>
                        <h1>Laporan &amp; Statistik</h1>
                        <p>Ringkasan transaksi peminjaman, tren, dan denda.</p>
                    </div>

                    <div class="page-actions">
                        <div class="report-filters">
                            <div class="form-group">
                                <label class="form-label" for="startDate">Tanggal Awal</label>
                                <input type="date" id="startDate" name="startDate" class="field-control" />
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="endDate">Tanggal Akhir</label>
                                <input type="date" id="endDate" name="endDate" class="field-control" />
                            </div>
                            <button type="button" id="btnFilterPeriode" class="btn btn-light">Terapkan</button>
                        </div>
                        <button type="button" id="btnBukaModalLaporan" class="btn btn-primary">
                            <span data-icon="download"></span><span>Lihat Laporan</span>
                        </button>
                    </div>
                </div>

                <div id="laporanError" class="form-alert error mb-20" hidden></div>

                <div class="stat-grid">
                    <div class="stat-card">
                        <div class="stat-card-top stat-card-top--right-icon">
                            <div class="stat-title">Total Pengajuan</div>
                            <span class="stat-icon blue" data-icon="requests"></span>
                        </div>
                        <div class="stat-value" id="statTotalPengajuan">0</div>
                        <p class="stat-note" id="periodeLabel">Semua periode</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-top stat-card-top--right-icon">
                            <div class="stat-title">Total Dikembalikan</div>
                            <span class="stat-icon green" data-icon="checkCircle"></span>
                        </div>
                        <div class="stat-value" id="statTotalDikembalikan">0</div>
                        <p class="stat-note">Transaksi selesai</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-top stat-card-top--right-icon">
                            <div class="stat-title">Sedang Overdue</div>
                            <span class="stat-icon orange" data-icon="warning"></span>
                        </div>
                        <div class="stat-value" id="statSedangOverdue">0</div>
                        <p class="stat-note">Lewat tenggat</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-top stat-card-top--right-icon">
                            <div class="stat-title">Akumulasi Denda</div>
                            <span class="stat-icon purple" data-icon="reports"></span>
                        </div>
                        <div class="stat-value" id="statTotalDenda">Rp 0</div>
                        <p class="stat-note">Nominal tercatat</p>
                    </div>
                </div>

                <div class="report-grid">
                    <section class="panel">
                        <div class="panel-header">
                            <div>
                                <h3>Tren Peminjaman</h3>
                                <p>Distribusi transaksi peminjaman per hari pada periode terpilih</p>
                                <div class="trend-headline-stat" id="trenTotalAngka">0</div>
                                <div class="trend-headline-sub">Peminjaman seiring waktu</div>
                            </div>
                        </div>
                        <div class="panel-body pt-0">
                            <div class="chart-box">
                                <canvas id="peminjamanChart" aria-label="Grafik tren peminjaman"></canvas>
                            </div>
                        </div>
                    </section>

                    <section class="panel">
                        <div class="panel-header">
                            <div>
                                <h3>Ruang Favorit</h3>
                                <p>Jumlah peminjaman per ruangan</p>
                            </div>
                        </div>
                        <div class="panel-body pt-0">
                            <div class="chart-box chart-box--tall">
                                <canvas id="ruanganChart" aria-label="Grafik jumlah peminjaman per ruangan"></canvas>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="report-grid mt-20">
                    <section class="panel table-panel mt-0">
                        <div class="panel-header">
                            <div>
                                <h3>Daftar Denda</h3>
                                <p>Transaksi peminjaman dengan nominal denda &gt; 0</p>
                            </div>
                            <button type="button" id="btnPrintLaporan" class="btn btn-light btn-xs">Cetak</button>
                        </div>
                        <div class="table-scroller">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Kode Objek</th>
                                        <th>Nama Peminjam</th>
                                        <th>Nominal Denda</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="dendaBody">
                                    <tr>
                                        <td colspan="4" class="muted">Memuat data...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section class="panel">
                        <div class="panel-header">
                            <div>
                                <h3>Total Denda Periode</h3>
                                <p>Akumulasi denda pada rentang tanggal terpilih</p>
                            </div>
                        </div>
                        <div class="report-summary">
                            <div class="mini-kpi mt-0">
                                <span>Akumulasi Denda</span>
                                <strong id="ringkasanTotalDenda">Rp 0</strong>
                            </div>
                            <p class="form-hint mt-16">
                                Status <strong>L</strong> menunjukkan denda/transaksi sudah selesai
                                (<code>returned</code>), sedangkan <strong>B</strong> menandakan belum lunas/masih
                                berjalan.
                            </p>
                        </div>
                    </section>
                </div>
            </main>

            <footer class="app-footer">
                <span>Pinjemin &mdash; Sistem Inventaris &amp; Peminjaman Kampus</span>
                <span>Sistem Peminjaman Kampus</span>
            </footer>
        </div>
    </div>

    <div class="mobile-backdrop" id="mobileBackdrop" hidden></div>

    <div class="modal-layer" id="modalLayer" hidden>
        <div class="modal-backdrop" data-action="close-modal"></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="modal-header">
                <h2 id="modalTitle">Laporan Tersimpan</h2>
                <button type="button" class="icon-btn" id="closeModalBtn" data-action="close-modal"
                    aria-label="Tutup">
                    <span data-icon="x"></span>
                </button>
            </div>

            <div id="modalBody" class="modal-body">
                <div id="laporanModalError" class="form-alert error" hidden></div>
                <div id="laporanModalSuccess" class="form-alert" hidden></div>

                <div class="table-scroller">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Dari</th>
                                <th>Sampai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="laporanTersimpanBody"></tbody>
                    </table>
                </div>

                <div class="form-divider mt-20 mb-20"></div>
                <h3 class="mt-0 mb-16" id="formLaporanHeading">Simpan Laporan Baru</h3>

                <form id="simpanLaporanForm" class="form-grid">
                    <div class="form-group full">
                        <label class="form-label" for="namaLaporanInput">Nama Laporan</label>
                        <input type="text" id="namaLaporanInput" name="nama_laporan" class="field-control"
                            maxlength="100" placeholder="Contoh: Laporan Oktober 2026" required />
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tanggalAwalInput">Tanggal Awal</label>
                        <input type="date" id="tanggalAwalInput" name="tanggal_awal" class="field-control"
                            required />
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tanggalAkhirInput">Tanggal Akhir</label>
                        <input type="date" id="tanggalAkhirInput" name="tanggal_akhir" class="field-control"
                            required />
                    </div>
                    <div class="form-group full">
                        <div class="modal-save-footer">
                            <button type="submit" id="btnSubmitLaporan" class="btn btn-primary">
                                <span data-icon="download"></span><span>Save Laporan</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div id="toastStack" class="toast-stack" aria-live="polite"></div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <script src="{{ asset('js/laporan.js') }}" defer></script>
    <script src="{{ asset('js/sidebar-icons.js') }}" defer></script>
</body>

</html>
