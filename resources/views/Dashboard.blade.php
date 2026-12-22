<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#0b2459" />
    <meta name="description" content="Pinjemin — panel admin inventaris dan peminjaman barang serta ruangan kampus." />
    <title>Dashboard — Pinjemin Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/brand-blue.css') }}" />
</head>

<body>
    @php
        $statusMeta = function (?string $status): array {
            return match ($status) {
                'approved' => ['label' => 'Disetujui', 'class' => 'approved'],
                'borrowed' => ['label' => 'Sedang Dipinjam', 'class' => 'borrowed'],
                'returned' => ['label' => 'Dikembalikan', 'class' => 'returned'],
                'rejected' => ['label' => 'Ditolak', 'class' => 'rejected'],
                'overdue' => ['label' => 'Terlambat', 'class' => 'overdue'],
                default => ['label' => 'Menunggu', 'class' => 'pending'],
            };
        };

        $lainnyaCount = max(0, $totalPengajuan - ($sedangDipinjamCount + $totalPengembalianCount));
        $maxTrend = max(1, max($trendValues ?: [1]));
    @endphp

    <div class="app-shell" id="appShell">
        <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
            <a class="brand" href="{{ url('/') }}" aria-label="Pinjemin, ke dashboard">
                <span class="brand-symbol" aria-hidden="true">
                    <img src="{{ asset('img/pinjemin-logo.png') }}" alt="" />
                </span>
                <span class="brand-copy">
                    <strong>pinjemin<span class="brand-dot">.</span></strong>
                    <small>SISTEM PEMINJAMAN KAMPUS</small>
                </span>
            </a>
            <div class="sidebar-label">MENU UTAMA</div>
            <nav class="sidebar-nav" id="sidebarNav">
                <a href="{{ url('/') }}" data-page="dashboard"
                    class="nav-link {{ request()->is('/') || request()->is('Dashboard*') ? 'active' : '' }}">
                    <span data-icon="dashboard"></span><span>Dashboard</span>
                </a>
                <a href="{{ url('/Mahasiswa') }}" data-page="users"
                    class="nav-link {{ request()->is('Mahasiswa*') || request()->is('Profil*') ? 'active' : '' }}">
                    <span data-icon="users"></span><span>User Management</span>
                </a>
                <a href="{{ url('/Item') }}" data-page="catalog"
                    class="nav-link {{ request()->is('Item*') || request()->routeIs('items.*') ? 'active' : '' }}">
                    <span data-icon="catalog"></span><span>Katalog Aset</span>
                </a>
                <a href="{{ url('/Pengajuan') }}" data-page="requests"
                    class="nav-link {{ request()->is('Pengajuan*') ? 'active' : '' }}">
                    <span data-icon="requests"></span><span>Pengajuan</span>
                    <span class="nav-count" id="pendingCount">{{ $menungguCount ?? ($jumlahPending ?? 0) }}</span>
                </a>
                <a href="{{ url('/Pengembalian') }}" data-page="returns"
                    class="nav-link {{ request()->is('Pengembalian*') ? 'active' : '' }}">
                    <span data-icon="returns"></span><span>Pengembalian</span>
                </a>
                <a href="{{ url('/Laporan') }}" data-page="reports"
                    class="nav-link {{ request()->is('Laporan*') ? 'active' : '' }}">
                    <span data-icon="reports"></span><span>Laporan &amp; Statistika</span>
                </a>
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

            <main id="pageContent" class="page-content" tabindex="-1" aria-live="polite">
                <div class="page-heading">
                    <div>
                        <div class="eyebrow">RINGKASAN OPERASIONAL</div>
                        <h1>Dashboard</h1>
                        <p>Pantau inventaris, pengajuan, dan aktivitas peminjaman kampus hari ini.</p>
                    </div>
                    <div class="page-actions">
                        <a href="{{ route('pengajuan') }}" class="btn btn-primary">Kelola Pengajuan</a>
                        <a href="{{ route('laporan.index') }}" class="btn btn-light">Lihat Laporan</a>
                    </div>
                </div>

                {{-- Hero Banner --}}
                <section class="hero-panel">
                    <div class="hero-copy">
                        <div class="eyebrow">SELAMAT DATANG KEMBALI, ADMIN</div>
                        <h2>Semua kebutuhan kampus, lebih mudah dengan Pinjemin.</h2>
                        <p>Kelola peminjaman barang dan ruangan dengan cepat, tercatat, dan terorganisasi dalam satu
                            sistem.</p>
                    </div>
                    <div class="hero-brand-emblem" aria-hidden="true">
                        <img src="{{ asset('img/pinjemin-logo.png') }}" alt="" />
                    </div>
                </section>

                {{-- 4 Kartu Metrik --}}
                <section class="stat-grid">
                    <div class="stat-card">
                        <div class="stat-card-top">
                            <span class="stat-icon green">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                            </span>
                            <span class="stat-delta">Live data</span>
                        </div>
                        <div class="stat-title">Aset / Ruangan Tersedia</div>
                        <div class="stat-value">{{ $totalStokTersedia }}</div>
                        <p class="stat-note">dari {{ $totalJenisItem }} jenis aset tercatat
                            ({{ $totalStokKeseluruhan }} total unit)</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-top">
                            <span class="stat-icon orange">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </span>
                            <span class="stat-delta">Live data</span>
                        </div>
                        <div class="stat-title">Total Pengajuan</div>
                        <div class="stat-value">{{ $totalPengajuan }}</div>
                        <p class="stat-note">{{ $menungguCount }} menunggu persetujuan</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-top">
                            <span class="stat-icon blue">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                    </path>
                                </svg>
                            </span>
                            <span class="stat-delta">Live data</span>
                        </div>
                        <div class="stat-title">Sedang Dipinjam</div>
                        <div class="stat-value">{{ $sedangDipinjamCount }}</div>
                        <p class="stat-note">transaksi aktif / berjalan</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-top">
                            <span class="stat-icon purple">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="9 14 4 9 9 4"></polyline>
                                    <path d="M20 20v-7a4 4 0 0 0-4-4H4"></path>
                                </svg>
                            </span>
                            <span class="stat-delta">Live data</span>
                        </div>
                        <div class="stat-title">Total Pengembalian</div>
                        <div class="stat-value">{{ $totalPengembalianCount }}</div>
                        <p class="stat-note">transaksi telah selesai</p>
                    </div>
                </section>

                {{-- Grafik Tren & Status Peminjaman --}}
                <section class="dashboard-columns">
                    <div class="panel">
                        <div class="panel-header">
                            <div>
                                <h3>Tren Peminjaman Barang &amp; Ruangan</h3>
                                <p>Jumlah pengajuan selama enam bulan terakhir</p>
                            </div>
                            <a href="{{ route('laporan.index') }}" class="panel-link">Lihat laporan &rarr;</a>
                        </div>

                        <div class="chart-wrap">
                            <div
                                style="display:grid; grid-template-columns:repeat(6, 1fr); gap:12px; align-items:end; min-height:175px; padding-top:12px;">
                                @foreach ($trendLabels as $idx => $bulan)
                                    @php
                                        $val = $trendValues[$idx] ?? 0;
                                        $isLatest = $idx === count($trendLabels) - 1;
                                        $heightPct = $val > 0 ? max(14, round(($val / $maxTrend) * 100)) : 4;
                                    @endphp
                                    <div style="display:flex; flex-direction:column; align-items:center; gap:8px;">
                                        <span class="muted text-small text-strong">{{ $val }}</span>
                                        <div
                                            style="width:100%; max-width:38px; height:120px; display:flex; align-items:flex-end;">
                                            <div
                                                style="width:100%; height:{{ $heightPct }}%; border-radius:8px; background:{{ $isLatest ? '#166dde' : ($val > 0 ? '#b9d8fa' : '#e8eef7') }};">
                                            </div>
                                        </div>
                                        <span
                                            class="text-small {{ $isLatest ? 'text-strong' : 'muted' }}">{{ $bulan }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel-header">
                            <div>
                                <h3>Status Peminjaman</h3>
                                <p>Distribusi seluruh transaksi</p>
                            </div>
                        </div>

                        @php
                            $totalDonut = max(1, (int) $totalPengajuan);
                            $pctDipinjam = ($sedangDipinjamCount / $totalDonut) * 100;
                            $pctSelesai = ($totalPengembalianCount / $totalDonut) * 100;
                            $stop1 = round($pctDipinjam, 2);
                            $stop2 = round($pctDipinjam + $pctSelesai, 2);

                            $donutGradient =
                                $totalPengajuan > 0
                                    ? "conic-gradient(#166dde 0% {$stop1}%, #158c9b {$stop1}% {$stop2}%, #d5dfec {$stop2}% 100%)"
                                    : 'conic-gradient(#e5edf7 0% 100%)';
                        @endphp

                        <div class="donut-wrap">
                            <div class="donut"
                                style="width:136px; height:136px; border-radius:50%; background:{{ $donutGradient }}; display:grid; place-items:center; position:relative; flex-shrink:0;">
                                <div
                                    style="width:94px; height:94px; border-radius:50%; background:#ffffff; display:grid; place-items:center; box-shadow:inset 0 0 0 1px #eef3fa;">
                                    <div style="text-align:center;">
                                        <div class="stat-value" style="font-size:22px; margin-top:0;">
                                            {{ $totalPengajuan }}</div>
                                        <small class="muted">Total</small>
                                    </div>
                                </div>
                            </div>

                            <div class="legend-stack">
                                <div class="legend-row">
                                    <span class="legend-text"><i class="legend-dot"
                                            style="background:#166dde;"></i>Sedang Dipinjam</span>
                                    <strong>{{ $sedangDipinjamCount }}</strong>
                                </div>
                                <div class="legend-row">
                                    <span class="legend-text"><i class="legend-dot"
                                            style="background:#158c9b;"></i>Selesai</span>
                                    <strong>{{ $totalPengembalianCount }}</strong>
                                </div>
                                <div class="legend-row">
                                    <span class="legend-text"><i class="legend-dot"
                                            style="background:#8090a7;"></i>Lainnya</span>
                                    <strong>{{ $lainnyaCount }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Riwayat Peminjaman Terbaru --}}
                <section class="panel table-panel">
                    <div class="panel-header">
                        <div>
                            <h3>Riwayat Peminjaman Terbaru</h3>
                            <p>Aktivitas terakhir dari seluruh pengguna</p>
                        </div>
                        <a href="{{ route('pengajuan') }}" class="panel-link">Lihat semua &rarr;</a>
                    </div>

                    <div class="table-scroller">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID Pengajuan</th>
                                    <th>Peminjam</th>
                                    <th>Aset / Ruangan</th>
                                    <th>Status</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayat as $row)
                                    @php
                                        $st = $statusMeta($row->status ?? null);
                                        $namaMhs = $row->nama_mahasiswa ?? 'Mahasiswa #' . $row->nim;
                                        $nimMhs = $row->nim_mahasiswa ?? $row->nim;
                                        $namaItem = $row->nama_item ?? 'Item #' . $row->IC;
                                        $kodeItem = $row->kode_item ?? $row->IC;
                                        $inisial = collect(explode(' ', $namaMhs))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn($n) => mb_strtoupper(mb_substr($n, 0, 1)))
                                            ->implode('');
                                        $tglLabel = $row->mulai_pinjam
                                            ? \Illuminate\Support\Carbon::parse($row->mulai_pinjam)
                                                ->locale('id')
                                                ->translatedFormat('d M Y')
                                            : ($row->created_at
                                                ? \Illuminate\Support\Carbon::parse($row->created_at)
                                                    ->locale('id')
                                                    ->translatedFormat('d M Y')
                                                : '-');

                                        $tipeItem = strtolower((string) ($row->tipe_item ?? ''));
                                        $namaLower = strtolower((string) $namaItem);

                                        if (
                                            $tipeItem === 'ruangan' ||
                                            str_contains($namaLower, 'ruang') ||
                                            str_contains($namaLower, 'seminar') ||
                                            str_contains($namaLower, 'meeting')
                                        ) {
                                            $thumbClass = 'blue';
                                            $assetSvg =
                                                '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"></rect><line x1="9" y1="7" x2="10" y2="7"></line><line x1="14" y1="7" x2="15" y2="7"></line><line x1="9" y1="11" x2="10" y2="11"></line><line x1="14" y1="11" x2="15" y2="11"></line><path d="M10 22v-4h4v4"></path></svg>';
                                        } elseif (
                                            str_contains($namaLower, 'mic') ||
                                            str_contains($namaLower, 'microphone') ||
                                            str_contains($namaLower, 'audio') ||
                                            str_contains($namaLower, 'speaker')
                                        ) {
                                            $thumbClass = 'yellow';
                                            $assetSvg =
                                                '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path><path d="M19 10v2a7 7 0 0 1-14 0v-2"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>';
                                        } elseif (
                                            str_contains($namaLower, 'kamera') ||
                                            str_contains($namaLower, 'camera') ||
                                            str_contains($namaLower, 'tripod')
                                        ) {
                                            $thumbClass = 'purple';
                                            $assetSvg =
                                                '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>';
                                        } elseif (
                                            str_contains($namaLower, 'laptop') ||
                                            str_contains($namaLower, 'monitor')
                                        ) {
                                            $thumbClass = 'blue';
                                            $assetSvg =
                                                '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"></rect><line x1="2" y1="20" x2="22" y2="20"></line></svg>';
                                        } else {
                                            $thumbClass = '';
                                            $assetSvg =
                                                '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>';
                                        }
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="cell-title">{{ $row->kode_peminjaman }}</div>
                                            <div class="cell-subtitle">{{ $tglLabel }}</div>
                                        </td>
                                        <td>
                                            <div class="cell-flex">
                                                <span class="user-avatar">{{ $inisial ?: 'MH' }}</span>
                                                <div>
                                                    <div class="cell-title">{{ $namaMhs }}</div>
                                                    <div class="cell-subtitle">{{ $nimMhs }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="cell-flex">
                                                <span class="asset-thumb {{ $thumbClass }}"
                                                    aria-hidden="true">{!! $assetSvg !!}</span>
                                                <div>
                                                    <div class="cell-title">{{ $namaItem }}</div>
                                                    <div class="cell-subtitle">{{ $kodeItem }}
                                                        ({{ $row->jumlah }} unit)
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="status {{ $st['class'] }}">{{ $st['label'] }}</span>
                                        </td>
                                        <td>
                                            <button type="button" class="icon-btn"
                                                data-open-modal="detail-peminjaman-{{ $row->id }}"
                                                title="Detail peminjaman" aria-label="Detail peminjaman">
                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <h4>Belum ada riwayat peminjaman</h4>
                                                <p>Data transaksi peminjaman akan muncul di sini setelah tercatat di
                                                    sistem.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>

            <footer class="app-footer">
                <span>Pinjemin — Sistem Inventaris &amp; Peminjaman Kampus</span>
                <span>Sistem Peminjaman Kampus</span>
            </footer>
        </div>
    </div>

    <div class="mobile-backdrop" id="mobileBackdrop" hidden></div>

    {{-- Modal Detail Per Transaksi --}}
    @foreach ($riwayat as $row)
        @php
            $st = $statusMeta($row->status ?? null);
            $tipeItem = strtolower((string) ($row->tipe_item ?? ''));
            $satuanJumlah = $tipeItem === 'ruangan' ? 'ruang' : 'unit';

            $dibuatLabel = $row->created_at
                ? \Illuminate\Support\Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y, H.i')
                : '—';
            $mulaiLabel = $row->mulai_pinjam
                ? \Illuminate\Support\Carbon::parse($row->mulai_pinjam)->locale('id')->translatedFormat('d M Y, H.i')
                : '—';
            $batasLabel = $row->batas_kembali
                ? \Illuminate\Support\Carbon::parse($row->batas_kembali)->locale('id')->translatedFormat('d M Y, H.i')
                : '—';
            $kembaliLabel = $row->waktu_pengembalian
                ? \Illuminate\Support\Carbon::parse($row->waktu_pengembalian)
                    ->locale('id')
                    ->translatedFormat('d M Y, H.i')
                : '—';

            $resolveFoto = function (?string $path): ?string {
                if (!$path) {
                    return null;
                }
                if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '/'])) {
                    return $path;
                }
                return asset('storage/' . ltrim($path, '/'));
            };

            $fotoIdentitasUrl = $resolveFoto($row->foto_identitas ?? null);
            $fotoBarangUrl = $resolveFoto($row->foto_barang ?? null);
            $fotoPenyerahanUrl = $resolveFoto($row->foto_penyerahan ?? null);
            $fotoPengembalianUrl = $resolveFoto($row->foto_pengembalian ?? null);
        @endphp

        <div class="modal-layer" id="detail-peminjaman-{{ $row->id }}" hidden>
            <div class="modal-backdrop" data-close-modal></div>
            <section class="modal-panel" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow">RIWAYAT TRANSAKSI</div>
                        <h2>Detail Transaksi {{ $row->kode_peminjaman }}</h2>
                    </div>
                    <button type="button" class="icon-button" data-close-modal aria-label="Tutup">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="justify-between" style="margin-bottom: 14px;">
                        <span class="muted text-small">Dibuat {{ $dibuatLabel }}</span>
                        <span class="status {{ $st['class'] }}">{{ $st['label'] }}</span>
                    </div>

                    <div class="detail-section mt-0" style="border-top: 0; padding-top: 0;">
                        <h4>Informasi Peminjaman</h4>
                        <div class="detail-grid">
                            <div class="detail-field">
                                <label>Nama Peminjam</label>
                                <strong>{{ $row->nama_mahasiswa ?? 'Mahasiswa #' . $row->nim }}</strong>
                            </div>
                            <div class="detail-field">
                                <label>NPM / NIP</label>
                                <strong>{{ $row->nim_mahasiswa ?? $row->nim }}</strong>
                            </div>
                            <div class="detail-field full">
                                <label>Aset / Ruangan</label>
                                <strong>{{ $row->nama_item ?? 'Item #' . $row->IC }}</strong>
                            </div>
                            <div class="detail-field">
                                <label>Jumlah</label>
                                <strong>{{ $row->jumlah }} {{ $satuanJumlah }}</strong>
                            </div>
                            <div class="detail-field">
                                <label>Tanggal Mulai</label>
                                <strong>{{ $mulaiLabel }}</strong>
                            </div>
                            <div class="detail-field full">
                                <label>Batas Kembali</label>
                                <strong>{{ $batasLabel }}</strong>
                            </div>
                            <div class="detail-field full">
                                <label>Keperluan</label>
                                <strong>{{ $row->keperluan ?: '—' }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="detail-section">
                        <h4>Dokumentasi</h4>
                        <div class="detail-grid">
                            <div class="detail-field full">
                                <label>Kartu Identitas</label>
                                @if ($fotoIdentitasUrl)
                                    <img src="{{ $fotoIdentitasUrl }}"
                                        alt="Kartu Identitas {{ $row->kode_peminjaman }}" class="evidence-preview" />
                                @else
                                    <div class="no-evidence">Belum ada lampiran identitas.</div>
                                @endif
                            </div>

                            <div class="detail-field full">
                                <label>Foto Barang yang Diajukan</label>
                                @if ($tipeItem === 'ruangan')
                                    <div class="no-evidence">Tidak diperlukan untuk ruangan.</div>
                                @elseif ($fotoBarangUrl)
                                    <img src="{{ $fotoBarangUrl }}" alt="Foto Barang {{ $row->kode_peminjaman }}"
                                        class="evidence-preview" />
                                @else
                                    <div class="no-evidence">Belum ada lampiran foto barang.</div>
                                @endif
                            </div>

                            <div class="detail-field full">
                                <label>Bukti Serah Terima</label>
                                @if ($fotoPenyerahanUrl)
                                    <img src="{{ $fotoPenyerahanUrl }}"
                                        alt="Bukti Serah Terima {{ $row->kode_peminjaman }}"
                                        class="evidence-preview" />
                                @else
                                    <div class="no-evidence">Belum ada foto penyerahan.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="detail-section">
                        <h4>Hasil Pengembalian</h4>
                        <div class="detail-grid">
                            <div class="detail-field">
                                <label>Dikembalikan</label>
                                <strong>{{ $kembaliLabel }}</strong>
                            </div>
                            <div class="detail-field">
                                <label>Kondisi</label>
                                <strong>{{ $row->kondisi_barang ?: '—' }}</strong>
                            </div>
                            <div class="detail-field full">
                                <label>Denda</label>
                                <strong>Rp {{ number_format((int) ($row->denda ?? 0), 0, ',', '.') }}</strong>
                            </div>
                            <div class="detail-field full">
                                <label>Catatan</label>
                                <strong>{{ $row->catatan_pengembalian ?: '—' }}</strong>
                            </div>
                            <div class="detail-field full">
                                @if ($fotoPengembalianUrl)
                                    <label>Foto Kondisi Pengembalian</label>
                                    <img src="{{ $fotoPengembalianUrl }}"
                                        alt="Foto Pengembalian {{ $row->kode_peminjaman }}"
                                        class="evidence-preview" />
                                @else
                                    <div class="no-evidence">Belum ada foto
                                        kondisi{{ $tipeItem === 'ruangan' ? ' ruangan' : '' }}.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-light" data-close-modal>Tutup</button>
                    </div>
                </div>
            </section>
        </div>
    @endforeach

    <script src="{{ asset('js/mahasiswa.js') }}" defer></script>
    <script src="{{ asset('js/sidebar-icons.js') }}" defer></script>
</body>

</html>
