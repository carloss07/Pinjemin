<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#0b2459" />
    <meta name="description" content="Pinjemin — panel admin inventaris dan peminjaman barang serta ruangan kampus." />
    <title>Pinjemin — Admin Kampus</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/brand-blue.css') }}" />
</head>

<body>
    <div class="app-shell" id="appShell">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
            <a class="brand" href="{{ url('/') }}" aria-label="Pinjemin, ke dashboard">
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

        <!-- MAIN FRAME -->
        <div class="main-frame">
            <button type="button" class="mobile-menu-fab" id="menuToggle" aria-label="Buka atau tutup sidebar"
                aria-controls="sidebar" aria-expanded="false">
                <span data-icon="menu"></span>
                <span>Menu</span>
            </button>

            <main id="pageContent" class="page-content" tabindex="-1" aria-live="polite">
                <!-- Flash Notification dari Laravel -->
                <?php if (session('success')): ?>
                <div class="page-banner">
                    <strong>Berhasil:</strong> <?php echo e(session('success')); ?>
                </div>
                <?php endif; ?>
                <?php if ($errors->any()): ?>
                <div class="form-alert error mb-20">
                    <ul class="mb-0 mt-0">
                        <?php foreach ($errors->all() as $error): ?>
                        <li><?php echo e($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="page-heading">
                    <div>
                        <div class="eyebrow">PERMINTAAN PEMINJAMAN</div>
                        <h1>Pengajuan Peminjaman</h1>
                        <p>Kelola permintaan, validasi jadwal, dan proses serah terima aset.</p>
                    </div>

                    <div class="page-actions">
                        <button class="btn btn-light" type="button" data-action="show-calendar">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                                <path d="M7 2v6M17 2v6M3 11h18"></path>
                            </svg>
                            Kalender Ketersediaan
                        </button>

                        <button class="btn btn-primary" type="button" data-action="add-request">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                            Buat Pengajuan
                        </button>
                    </div>
                </div>

                <!-- MINI KPI -->
                <div class="mini-kpi-row">
                    <div class="mini-kpi">
                        <span>Menunggu Persetujuan</span>
                        <strong> <?php echo e($menungguCount ?? 0); ?></strong>
                    </div>
                    <div class="mini-kpi">
                        <span>Disetujui, Belum Diserahkan</span>
                        <strong><?php echo e($disetujuiCount ?? 0); ?></strong>
                    </div>
                    <div class="mini-kpi">
                        <span>Sedang Dipinjam</span>
                        <strong><?php echo e($dipinjamCount ?? 0); ?></strong>
                    </div>
                </div>

                <!-- TABEL DATA -->
                <section class="panel">
                    <div class="filters-bar">
                        <div class="search-wrap">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>
                            <input class="field-control" type="search" id="searchInput"
                                placeholder="Cari ID, nama, NPM, aset...">
                        </div>
                        <select class="field-control filter-select" id="statusFilter">
                            <option value="">Semua Status</option>
                            <option value="pending">Tertunda</option>
                            <option value="approved">Disetujui</option>
                            <option value="borrowed">Dipinjam</option>
                            <option value="overdue">Terlambat</option>
                            <option value="returned">Dikembalikan</option>
                            <option value="rejected">Ditolak</option>
                            <option value="canceled">Dibatalkan</option>
                        </select>
                    </div>

                    <div class="table-scroller">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID &amp; Tanggal</th>
                                    <th>Peminjam</th>
                                    <th>Barang / Ruangan</th>
                                    <th>Periode Peminjaman</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($peminjamanList->isNotEmpty()): ?>
                                <?php foreach ($peminjamanList as $row): ?>
                                <?php
                                $statusLabels = [
                                    'pending' => 'Tertunda',
                                    'approved' => 'Disetujui',
                                    'borrowed' => 'Dipinjam',
                                    'overdue' => 'Terlambat',
                                    'returned' => 'Dikembalikan',
                                    'rejected' => 'Ditolak',
                                    'canceled' => 'Dibatalkan',
                                ];
                                $inisial = collect(explode(' ', $row->mahasiswa->nama ?? 'US'))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                                ?>
                                <tr data-status="<?php echo e($row->status); ?>">
                                    <td>
                                        <div class="cell-title"><?php echo e($row->kode_peminjaman); ?></div>
                                        <div class="cell-subtitle"><?php echo e($row->created_at->format('d M Y')); ?></div>
                                    </td>
                                    <td>
                                        <div class="cell-flex">
                                            <span class="user-avatar"><?php echo e($inisial); ?></span>
                                            <div>
                                                <div class="cell-title"><?php echo e($row->mahasiswa->nama ?? '-'); ?></div>
                                                <div class="cell-subtitle"><?php echo e($row->mahasiswa->nim ?? '-'); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="cell-flex">
                                            <span class="asset-thumb blue">
                                                <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="4" y="4" width="16" height="12" rx="1">
                                                    </rect>
                                                    <path d="M2 20h20l-2-4H4l-2 4Z"></path>
                                                </svg>
                                            </span>
                                            <div>
                                                <div class="cell-title"><?php echo e($row->item->nama ?? '-'); ?></div>
                                                <div class="cell-subtitle"><?php echo e($row->item->IC ?? '-'); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="cell-title"><?php echo e(\Carbon\Carbon::parse($row->mulai_pinjam)->format('d M Y, H.i')); ?></div>
                                        <div class="cell-subtitle">s.d. <?php echo e(\Carbon\Carbon::parse($row->batas_kembali)->format('d M Y, H.i')); ?></div>
                                    </td>
                                    <td><?php echo e($row->jumlah); ?></td>
                                    <td>
                                        <span class="status <?php echo e($row->status); ?>"><?php echo e($statusLabels[$row->status] ?? $row->status); ?></span>
                                    </td>
                                    <td>
                                        <div class="inline-actions">
                                            <!-- Tombol READ (Detail) -->
                                            <button type="button" class="icon-btn" data-action="view-request"
                                                data-kode="<?php echo e($row->kode_peminjaman); ?>" data-created="<?php echo e($row->created_at->format('d M Y, H.i')); ?>"
                                                data-status="<?php echo e($row->status); ?>"
                                                data-status-label="<?php echo e($statusLabels[$row->status] ?? $row->status); ?>"
                                                data-nama="<?php echo e($row->mahasiswa->nama ?? '-'); ?>" data-npm="<?php echo e($row->mahasiswa->nim ?? '-'); ?>"
                                                data-item="<?php echo e($row->item->nama ?? '-'); ?>"
                                                data-jumlah="<?php echo e($row->jumlah); ?> unit"
                                                data-mulai="<?php echo e(\Carbon\Carbon::parse($row->mulai_pinjam)->format('d M Y, H.i')); ?>" data-batas="<?php echo e(\Carbon\Carbon::parse($row->batas_kembali)->format('d M Y, H.i')); ?>"
                                                data-keperluan="<?php echo e($row->keperluan ?? '-'); ?>"
                                                data-foto-identitas="<?php echo e($row->foto_identitas ? asset('storage/' . $row->foto_identitas) : ''); ?>"
                                                data-foto-barang="<?php echo e($row->foto_barang ? asset('storage/' . $row->foto_barang) : ''); ?>"
                                                data-foto-penyerahan="<?php echo e($row->foto_penyerahan ? asset('storage/' . $row->foto_penyerahan) : ''); ?>"
                                                data-waktu-kembali="<?php echo e($row->waktu_pengembalian ? \Carbon\Carbon::parse($row->waktu_pengembalian)->format('d M Y, H.i') : '-'); ?>"
                                                data-kondisi="<?php echo e($row->kondisi_barang ?? '-'); ?>" data-denda="<?php echo e('Rp ' . number_format($row->denda ?? 0, 0, ',', '.')); ?>"
                                                data-catatan-kembali="<?php echo e($row->catatan_pengembalian ?: '—'); ?>"
                                                data-foto-pengembalian="<?php echo e($row->foto_pengembalian ? asset('storage/' . $row->foto_pengembalian) : ''); ?>" title="Lihat detail">
                                                <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </button>

                                            <?php if ($row->status === 'pending'): ?>
                                            <!-- Tombol UPDATE (Edit) -->
                                            <button type="button" class="icon-btn" data-action="edit-request"
                                                data-kode="<?php echo e($row->kode_peminjaman); ?>"
                                                data-update-url="<?php echo e(route('peminjaman.update', $row->id)); ?>"
                                                data-mahasiswa-id="<?php echo e($row->nim ?? $row->mahasiswa?->id); ?>"
                                                data-mahasiswa-label="<?php echo e(($row->mahasiswa->nama ?? '-') . ' · ' . ($row->mahasiswa->nim ?? '-')); ?>"
                                                data-item-id="<?php echo e($row->IC ?? $row->item?->id); ?>" data-mulai="<?php echo e(\Carbon\Carbon::parse($row->mulai_pinjam)->format('Y-m-d\TH:i')); ?>"
                                                data-batas="<?php echo e(\Carbon\Carbon::parse($row->batas_kembali)->format('Y-m-d\TH:i')); ?>" data-jumlah="<?php echo e($row->jumlah); ?>"
                                                data-keperluan="<?php echo e($row->keperluan); ?>"
                                                data-foto-identitas="<?php echo e($row->foto_identitas ? asset('storage/' . $row->foto_identitas) : ''); ?>"
                                                data-foto-barang="<?php echo e($row->foto_barang ? asset('storage/' . $row->foto_barang) : ''); ?>" title="Edit pengajuan">
                                                <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <!-- Setujui -->
                                            <form action="<?php echo e(route('peminjaman.status', $row->id)); ?>" method="POST"
                                                style="display:inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="icon-btn" title="Setujui pengajuan">
                                                    <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="m4 12 5 5L20 6"></path>
                                                    </svg>
                                                </button>
                                            </form>

                                            <!-- Tolak -->
                                            <form action="<?php echo e(route('peminjaman.status', $row->id)); ?>" method="POST"
                                                style="display:inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="icon-btn danger"
                                                    title="Tolak pengajuan">
                                                    <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="M5 5 19 19M19 5 5 19"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                            <?php endif; ?>

                                            <?php if ($row->status === 'approved'): ?>
                                            <!-- Tombol Buka Modal Serah Terima Aset -->
                                            <button type="button" class="icon-btn" data-action="handover-request"
                                                data-status-url="<?php echo e(route('peminjaman.status', $row->id)); ?>"
                                                data-item="<?php echo e($row->item->nama ?? '-'); ?>" data-nama="<?php echo e($row->mahasiswa->nama ?? '-'); ?>"
                                                title="Serah terima aset">
                                                <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m12 2 9 5-9 5-9-5 9-5Zm-9 5v10l9 5 9-5V7m-9 5v10"></path>
                                                </svg>
                                            </button>
                                            <?php endif; ?>

                                            <?php if (in_array($row->status, ['borrowed', 'overdue'])): ?>
                                            <!-- Tombol Buka Modal Catat Pengembalian -->
                                            <button type="button" class="icon-btn" data-action="return-request"
                                                data-status-url="{{ route('peminjaman.status', $row->id) }}"
                                                data-kode="{{ $row->kode_peminjaman }}"
                                                data-item="{{ $row->item->nama ?? '-' }}"
                                                data-nama="{{ $row->mahasiswa->nama ?? '-' }}"
                                                data-mulai="{{ \Carbon\Carbon::parse($row->mulai_pinjam)->format('Y-m-d\TH:i') }}"
                                                title="Catat pengembalian">
                                                <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 10h12a6 6 0 0 1 0 12h-2"></path>
                                                    <path d="m7 6-4 4 4 4M13 17l3 3-3 3"></path>
                                                </svg>
                                            </button>
                                            <?php endif; ?>

                                            <!-- DELETE -->
                                            <form action="<?php echo e(route('peminjaman.destroy', $row->id)); ?>" method="POST" style="display:inline"
                                                onsubmit="return confirm('Hapus transaksi <?php echo e($row->kode_peminjaman); ?>?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="icon-btn danger" title="Hapus">
                                                    <svg class="icon" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 10v7M14 10v7">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <h4>Belum ada pengajuan peminjaman</h4>
                                            <p>Klik tombol "Buat Pengajuan" di kanan atas untuk menambahkan transaksi
                                                pertama.</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="toolbar-desc"> <?php echo e($peminjamanList->count()); ?> transaksi ditampilkan. Alur: Tertunda → Disetujui →
                        Dipinjam → Dikembalikan.</div>
                </section>
            </main>

            <footer class="app-footer">
                <span>Pinjemin — Sistem Inventaris &amp; Peminjaman Kampus</span>
                <span>Sistem Peminjaman Kampus</span>
            </footer>
        </div>
    </div>

    <!-- =========================================================
       GLOBAL OVERLAYS & MODALS (DI LUAR TABEL & MAIN)
       ========================================================= -->
    <div class="mobile-backdrop" id="mobileBackdrop" hidden></div>

    <!-- 1. MODAL KALENDER KETERSEDIAAN -->
    <div class="modal-layer" id="calendarModal" hidden>
        <div class="modal-backdrop" data-action="close-modal"></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="calendarModalTitle">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">CEK 14 HARI KE DEPAN</div>
                    <h2 id="calendarModalTitle">Kalender Ketersediaan</h2>
                </div>
                <button type="button" class="icon-button" data-action="close-modal" aria-label="Tutup">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 5 19 19M19 5 5 19"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Pilih Aset / Ruangan</label>
                    <select class="field-control" id="calendarAssetSelect">
                        <option value="">Pilih aset</option>
                        <?php foreach ($itemList as $itm): ?>
                        <option value="<?php echo e($itm->id); ?>"><?php echo e($itm->nama); ?> (<?php echo e($itm->IC); ?>) — Stok:
                            <?php echo e($itm->jumlah); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="mt-20" id="calendarAvailability"></div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary" type="button" data-action="close-modal">Tutup</button>
                </div>
            </div>
        </section>
    </div>

    <!-- 2. MODAL CREATE (BUAT PENGAJUAN) -->
    <div class="modal-layer" id="requestModal" hidden>
        <div class="modal-backdrop" data-action="close-modal"></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="requestModalTitle">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">ADMINISTRASI PENGAJUAN</div>
                    <h2 id="requestModalTitle">Buat Pengajuan</h2>
                </div>
                <button type="button" class="icon-button" data-action="close-modal" aria-label="Tutup">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 5 19 19M19 5 5 19"></path>
                    </svg>
                </button>
            </div>

            <div class="modal-body">
                <form action="<?php echo e(route('peminjaman.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Akun Peminjam <span class="req-star">*</span></label>
                            <select class="field-control" name="nim" required>
                                <option value="">Pilih nama atau NPM peminjam</option>
                                @foreach ($mahasiswaList as $mhs)
                                    <option value="{{ $mhs->id }}">
                                        {{ $mhs->nama }} · {{ $mhs->nim }}
                                        ({{ ucfirst($mhs->role ?? 'Mahasiswa') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Barang / Ruangan <span class="req-star">*</span></label>
                            <select class="field-control" required name="IC">
                                <option value="">Pilih aset yang akan dipinjam</option>
                                <?php foreach ($itemList as $itm): ?>
                                <option value="<?php echo e($itm->id); ?>"><?php echo e($itm->nama); ?> (<?php echo e($itm->IC); ?>) —
                                    Tersedia: <?php echo e($itm->jumlah); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mulai Pinjam <span class="req-star">*</span></label>
                            <input class="field-control" required type="datetime-local" name="mulai_pinjam"
                                value="<?php echo e(now()->format('Y-m-d\TH:i')); ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Batas Pengembalian <span class="req-star">*</span></label>
                            <input class="field-control" required type="datetime-local" name="batas_kembali"
                                value="<?php echo e(now()->addHours(3)->format('Y-m-d\TH:i')); ?>">
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Jumlah (unit) <span class="req-star">*</span></label>
                            <input class="field-control" required type="number" min="1" name="jumlah"
                                value="1">
                            <div class="hint-box" id="availabilityFeedback">
                                Pilih aset dan periode peminjaman untuk melihat ketersediaan.
                            </div>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Keperluan Peminjaman <span class="req-star">*</span></label>
                            <!-- <textarea class="field-control textarea" name="keperluan" maxlength="400"
                                placeholder="Contoh: Kegiatan presentasi kelas"></textarea> -->
                            <input class="field-control" required type="text" name="keperluan" maxlength="400"
                                placeholder="Contoh: Kegiatan presentasi kelas"></input>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Foto Kartu Identitas Mahasiswa / Staf <span
                                    class="req-star">*</span></label>
                            <div class="file-upload">
                                <div style="flex:1">
                                    <strong>Lampirkan kartu identitas</strong>
                                    <small>JPG / PNG / WebP • maks. 8 MB</small>
                                    <input type="file" required name="foto_identitas"
                                        accept="image/png,image/jpeg,image/webp">
                                </div>
                            </div>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Foto Barang yang Dipinjam <span
                                    class="req-star">*</span></label>
                            <div class="file-upload">
                                <div style="flex:1">
                                    <strong>Unggah foto barang yang diajukan</strong>
                                    <small>JPG / PNG / WebP • maks. 8 MB</small>
                                    <input type="file" required name="foto_barang"
                                        accept="image/png,image/jpeg,image/webp">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-light" type="button" data-action="close-modal">Batal</button>
                        <button class="btn btn-primary" type="submit">Simpan Pengajuan</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- 3. MODAL READ (DETAIL TRANSAKSI DINAMIS) -->
    <div class="modal-layer" id="viewModal" hidden>
        <div class="modal-backdrop" data-action="close-modal"></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="viewModalTitle">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">RIWAYAT PEMINJAMAN</div>
                    <h2 id="viewModalTitle">Detail Peminjaman</h2>
                </div>
                <button type="button" class="icon-button" data-action="close-modal" aria-label="Tutup">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 5 19 19M19 5 5 19"></path>
                    </svg>
                </button>
            </div>

            <div class="modal-body">
                <div class="justify-between">
                    <span class="text-small muted" id="viewCreated">-</span>
                    <span class="status pending" id="viewStatusBadge">-</span>
                </div>

                <div class="detail-section">
                    <h4>Informasi Peminjaman</h4>
                    <div class="detail-grid">
                        <div class="detail-field">
                            <label>Nama Peminjam</label>
                            <strong id="viewNama">-</strong>
                        </div>
                        <div class="detail-field">
                            <label>NPM / NIP</label>
                            <strong id="viewNpm">-</strong>
                        </div>
                        <div class="detail-field full">
                            <label>Aset / Ruangan</label>
                            <strong id="viewItem">-</strong>
                        </div>
                        <div class="detail-field">
                            <label>Jumlah</label>
                            <strong id="viewJumlah">-</strong>
                        </div>
                        <div class="detail-field">
                            <label>Tanggal Mulai</label>
                            <strong id="viewMulai">-</strong>
                        </div>
                        <div class="detail-field full">
                            <label>Batas Kembali</label>
                            <strong id="viewBatas">-</strong>
                        </div>
                        <div class="detail-field full">
                            <label>Keperluan</label>
                            <strong id="viewKeperluan">-</strong>
                        </div>
                    </div>
                </div>

                <div class="detail-section">
                    <h4>Dokumentasi</h4>
                    <div class="text-small muted">Kartu Identitas</div>
                    <div id="viewIdentitasWrap" class="no-evidence">Tidak ada lampiran identitas.</div>

                    <div class="text-small muted mt-20">Foto Barang yang Diajukan</div>
                    <div id="viewBarangWrap" class="no-evidence">Tidak ada lampiran foto barang.</div>

                    <div class="text-small muted mt-20">Bukti Serah Terima </div>
                    <div id="viewPenyerahanWrap" class="no-evidence">Belum ada foto penyerahan.</div>
                </div>

                <div class="detail-section" id="viewReturnSection" hidden>
                    <h4>Hasil Pengembalian</h4>
                    <div class="detail-grid">
                        <div class="detail-field">
                            <label>Dikembalikan</label>
                            <strong id="viewWaktuKembali">-</strong>
                        </div>
                        <div class="detail-field">
                            <label>Kondisi</label>
                            <strong id="viewKondisi">-</strong>
                        </div>
                        <div class="detail-field">
                            <label>Denda</label>
                            <strong id="viewDenda">Rp&nbsp;0</strong>
                        </div>
                        <div class="detail-field full">
                            <label>Catatan</label>
                            <strong id="viewCatatanKembali">—</strong>
                        </div>
                    </div>
                    <div id="viewPengembalianWrap" class="no-evidence">Belum ada foto kondisi (data demo atau
                        ruangan).</div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-light" data-action="close-modal" type="button">Tutup</button>
                </div>
            </div>
        </section>
    </div>

    <!-- 4. MODAL UPDATE (EDIT PENGAJUAN DINAMIS) -->
    <div class="modal-layer" id="editModal" hidden>
        <div class="modal-backdrop" data-action="close-modal"></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">ADMINISTRASI PENGAJUAN</div>
                    <h2 id="editModalTitle">Edit Pengajuan</h2>
                </div>
                <button type="button" class="icon-button" data-action="close-modal" aria-label="Tutup">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 5 19 19M19 5 5 19"></path>
                    </svg>
                </button>
            </div>

            <div class="modal-body">
                <form id="editRequestForm" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="form-grid">

                        <!-- Akun Peminjam Dikunci (Read-only + Hidden ID) -->
                        <div class="form-group full">
                            <label class="form-label">Akun Peminjam</label>
                            <input class="field-control" type="text" id="editMahasiswaLabel" disabled>
                            <input type="hidden" name="nim" id="editMahasiswaId">
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Barang / Ruangan <span class="req-star">*</span></label>
                            <select class="field-control" required name="IC" id="editItemId">
                                <?php foreach ($itemList as $itm): ?>
                                <option value="<?php echo e($itm->id); ?>"><?php echo e($itm->nama); ?> (<?php echo e($itm->IC); ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mulai Pinjam <span class="req-star">*</span></label>
                            <input class="field-control" required type="datetime-local" name="mulai_pinjam"
                                id="editMulai">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Batas Pengembalian <span class="req-star">*</span></label>
                            <input class="field-control" required type="datetime-local" name="batas_kembali"
                                id="editBatas">
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Jumlah (unit) <span class="req-star">*</span></label>
                            <input class="field-control" required type="number" min="1" name="jumlah"
                                id="editJumlah">
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Keperluan Peminjaman</label>
                            <textarea class="field-control textarea" name="keperluan" id="editKeperluan" maxlength="400"></textarea>
                        </div>

                        <!-- Update Foto Kartu Identitas -->
                        <div class="form-group full">
                            <label class="form-label">Foto Kartu Identitas (Opsional jika tidak diubah)</label>
                            <div id="editIdentitasPreview" class="mb-20"></div>
                            <div class="file-upload">
                                <div style="flex:1">
                                    <strong>Ganti kartu identitas</strong>
                                    <small>Kosongkan jika tetap memakai foto lama • JPG / PNG / WebP • maks. 8
                                        MB</small>
                                    <input type="file" name="foto_identitas"
                                        accept="image/png,image/jpeg,image/webp">
                                </div>
                            </div>
                        </div>

                        <!-- Update Foto Barang -->
                        <div class="form-group full">
                            <label class="form-label">Foto Barang yang Dipinjam (Opsional jika tidak diubah)</label>
                            <div id="editBarangPreview" class="mb-20"></div>
                            <div class="file-upload">
                                <div style="flex:1">
                                    <strong>Ganti foto barang</strong>
                                    <small>Kosongkan jika tetap memakai foto lama • JPG / PNG / WebP • maks. 8
                                        MB</small>
                                    <input type="file" name="foto_barang"
                                        accept="image/png,image/jpeg,image/webp">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-light" type="button" data-action="close-modal">Batal</button>
                        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
    <!-- 5. MODAL SERAH TERIMA ASET -->
    <div class="modal-layer" id="handoverModal" hidden>
        <div class="modal-backdrop" data-action="close-modal"></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="handoverModalTitle">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">DOKUMENTASI SERAH TERIMA</div>
                    <h2 id="handoverModalTitle">Serah Terima Aset</h2>
                </div>
                <button type="button" class="icon-button" data-action="close-modal" aria-label="Tutup">
                    <span data-icon="x">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 5 19 19M19 5 5 19"></path>
                        </svg>
                    </span>
                </button>
            </div>

            <div class="modal-body">
                <form id="handoverForm" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input type="hidden" name="status" value="borrowed">

                    <div class="hint-box">
                        Konfirmasi serah terima <strong id="handoverItemName">-</strong> kepada <strong
                            id="handoverMhsName">-</strong>. Status berubah menjadi <b>Dipinjam</b>.
                    </div>

                    <div class="form-group mt-20">
                        <label class="form-label">Foto Bukti Penyerahan <span class="req-star">*</span></label>
                        <div class="file-upload">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M3 7h4l2-3h6l2 3h4v13H3V7Z"></path>
                                <circle cx="12" cy="13" r="4"></circle>
                            </svg>
                            <div style="flex:1">
                                <strong>Unggah foto saat penyerahan</strong>
                                <small>JPG / PNG / WebP • maks. 8 MB</small>
                                <input type="file" name="foto_penyerahan" accept="image/png,image/jpeg,image/webp"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-light" type="button" data-action="close-modal">Batal</button>
                        <button class="btn btn-primary" type="submit">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m4 12 5 5L20 6"></path>
                            </svg>
                            Konfirmasi Penyerahan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- 6. MODAL CATAT PENGEMBALIAN -->
    <div class="modal-layer" id="returnModal" hidden>
        <div class="modal-backdrop" data-action="close-modal"></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="returnModalTitle">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">VERIFIKASI PENGEMBALIAN</div>
                    <h2 id="returnModalTitle">Catat Pengembalian</h2>
                </div>
                <button type="button" class="icon-button" data-action="close-modal" aria-label="Tutup">
                    <span data-icon="x">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 5 19 19M19 5 5 19"></path>
                        </svg>
                    </span>
                </button>
            </div>
            <div class="modal-body">
                @error('waktu_pengembalian')
                    <div class="form-alert error mb-20" id="returnDateServerError" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <div class="form-alert error mb-20" id="returnDateError" role="alert" hidden>
                    Waktu pengembalian tidak boleh sebelum tanggal peminjaman.
                </div>

                <form id="returnForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="returned">
                    <div class="form-grid">
                        <div class="form-group full">
                            <div class="hint-box" id="returnAssetHint">
                                Barang: foto kondisi pengembalian wajib.
                            </div>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Tanggal &amp; Waktu Pengembalian <span
                                    class="req-star">*</span></label>
                            <input class="field-control" type="datetime-local" name="waktu_pengembalian"
                                value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kondisi Barang</label>
                            <select class="field-control" name="kondisi_barang">
                                <option value="baik">Baik</option>
                                <option value="rusak ringan">Rusak Ringan</option>
                                <option value="rusak berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Denda (Rp)</label>
                            <input class="field-control" name="denda" type="number" min="0"
                                max="1000000000" value="0" required>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Catatan Denda / Kerusakan</label>
                            <textarea class="field-control textarea" name="catatan_pengembalian" maxlength="500"
                                placeholder="Tuliskan catatan kondisi, kelengkapan, dan jika ada alasan denda..."></textarea>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Foto Kondisi Saat Pengembalian</label>
                            <div class="file-upload">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M3 7h4l2-3h6l2 3h4v13H3V7Z"></path>
                                    <circle cx="12" cy="13" r="4"></circle>
                                </svg>
                                <div style="flex:1">
                                    <strong>Upload foto bukti pengembalian</strong>
                                    <small>Wajib untuk barang, tidak wajib untuk ruangan • maksimal 8 MB</small>
                                    <input type="file" name="foto_pengembalian"
                                        accept="image/png,image/jpeg,image/webp">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="button" data-action="close-modal" class="btn btn-light">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m4 12 5 5L20 6"></path>
                            </svg>
                            Konfirmasi Pengembalian
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
    <?php
    $itemsForJs = $itemList
        ->map(function ($i) {
            return [
                'id' => $i->id,
                'nama' => $i->nama,
                'kode' => $i->IC,
                'total' => (int) $i->jumlah,
            ];
        })
        ->values();
    
    $bookingsForJs = $peminjamanList
        ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
        ->map(function ($p) {
            return [
                'id' => $p->id,
                'item_id' => $p->IC,
                'mulai' => \Carbon\Carbon::parse($p->mulai_pinjam)->format('Y-m-d\TH:i'),
                'batas' => \Carbon\Carbon::parse($p->batas_kembali)->format('Y-m-d\TH:i'),
                'jumlah' => (int) $p->jumlah,
            ];
        })
        ->values();
    ?>
    <!-- FLOATING TOAST NOTIFICATION -->
    <?php if (session('success') || session('error') || (isset($errors) && $errors->any())): ?>
    <div class="toast-stack" id="toastStack">
        <?php if (session('success')): ?>
        <div class="toast" role="status">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="m9 12 2 2 4-4"></path>
            </svg>
            <div class="toast-content">
                <span><?php echo e(session('success')); ?></span>
            </div>
        </div>
        <?php endif; ?>

        <?php if (session('error') || (isset($errors) && $errors->any())): ?>
        <div class="toast error" role="alert">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 8v4M12 16h.01"></path>
            </svg>
            <div class="toast-content">
                <span><?php echo e(session('error') ?? $errors->first()); ?></span>
            </div>
        </div>
        <?php endif; ?>
        @if (session('success') || session('error') || (isset($errors) && $errors->any()))
            <script>
                (function() {
                    const stack = document.getElementById('toastStack');
                    if (!stack) return;
                    stack.querySelectorAll('.toast').forEach((toast) => {
                        toast.style.cursor = 'pointer';
                        toast.addEventListener('click', () => toast.remove());
                        setTimeout(() => {
                            toast.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
                            toast.style.opacity = '0';
                            toast.style.transform = 'translateY(14px)';
                            setTimeout(() => {
                                toast.remove();
                                if (stack && stack.children.length === 0) {
                                    stack.remove();
                                }
                            }, 350);
                        }, 3500);
                    });
                })();
            </script>
        @endif
    </div>
    <?php endif; ?>

    <script>
        window.PINJEMIN_ITEMS = <?php echo json_encode($itemsForJs); ?>;
        window.PINJEMIN_BOOKINGS = <?php echo json_encode($bookingsForJs); ?>;
    </script>
    <script src="{{ asset('js/pengajuan.js') }}" defer></script>
    <script src="{{ asset('js/sidebar-icons.js') }}" defer></script>
</body>

</html>
