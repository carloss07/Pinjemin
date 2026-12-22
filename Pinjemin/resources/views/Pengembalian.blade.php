<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#0b2459" />
    <meta name="description" content="Pinjemin — panel admin inventaris dan peminjaman barang serta ruangan kampus." />
    <title>Pengembalian — Pinjemin Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/brand-blue.css') }}" />
</head>

<body>
    @php
        $renderIcon = function (string $name): string {
            return match ($name) {
                'plus'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="12" y1="5" x2="12" y2="19"></line>
        <line x1="5" y1="12" x2="19" y2="12"></line>
    </svg>',
                'check'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="20 6 9 17 4 12"></polyline>
    </svg>',
                'check-circle'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
        <polyline points="22 4 12 14.01 9 11.01"></polyline>
    </svg>',
                'x'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
    </svg>',
                'x-circle'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="15" y1="9" x2="9" y2="15"></line>
        <line x1="9" y1="9" x2="15" y2="15"></line>
    </svg>',
                'requests'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="10"></circle>
        <polyline points="12 6 12 12 16 14"></polyline>
    </svg>',
                'box'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
        <line x1="12" y1="22.08" x2="12" y2="12"></line>
    </svg>',
                'info'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="16" x2="12" y2="12"></line>
        <line x1="12" y1="8" x2="12.01" y2="8"></line>
    </svg>',
                'search'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
    </svg>',
                'eye'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
        <circle cx="12" cy="12" r="3"></circle>
    </svg>',
                'edit'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
    </svg>',
                'trash'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="3 6 5 6 21 6"></polyline>
        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
        <path d="M10 11v6"></path>
        <path d="M14 11v6"></path>
        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
    </svg>',
                'camera'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
        <circle cx="12" cy="13" r="4"></circle>
    </svg>',
                'building'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
        <line x1="9" y1="22" x2="9" y2="2"></line>
        <line x1="15" y1="22" x2="15" y2="2"></line>
        <line x1="4" y1="12" x2="20" y2="12"></line>
    </svg>',
                'mic'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path>
        <path d="M19 10v2a7 7 0 0 1-14 0v-2"></path>
        <line x1="12" y1="19" x2="12" y2="23"></line>
        <line x1="8" y1="23" x2="16" y2="23"></line>
    </svg>',
                'laptop'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="4" width="18" height="12" rx="2" ry="2"></rect>
        <line x1="2" y1="20" x2="22" y2="20"></line>
    </svg>',
                default
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4"></circle>
    </svg>',
            };
        };

        $statusLabels = $labels ?? [
            'pending' => 'Belum Disetujui',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'borrowed' => 'Masih Dipinjam',
            'overdue' => 'Terlambat',
            'returned' => 'Dikembalikan',
        ];
    @endphp
    <div class="app-shell" id="appShell">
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
                        data-icon="reports"></span><span>Laporan &amp; Statistika</span></a>
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-footnote">PINJEMIN &copy; 2026 <span id="copyrightYear"></span></div>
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
                        <div class="eyebrow">PENGEMBALIAN</div>
                        <h1>Pengembalian Barang &amp; Ruangan</h1>
                    </div>
                    <div class="page-actions">
                        <button class="btn btn-primary" type="button" data-open-modal="returnModal">
                            {!! $renderIcon('plus') !!}
                            Catat Pengembalian
                        </button>
                    </div>
                </div>
                {{-- Statistik --}}
                <div class="stat-grid">
                    @foreach ([['Belum Disetujui', 'pending', 'requests', 'orange'], ['Disetujui', 'approved', 'check-circle', 'blue'], ['Ditolak', 'rejected', 'x-circle', 'orange'], ['Masih Dipinjam', 'borrowed', 'box', 'purple']] as [$title, $key, $icon, $color])
                        <div class="stat-card">
                            <div class="stat-card-top">
                                <span class="stat-icon {{ $color }}">{!! $renderIcon($icon) !!}</span>
                            </div>
                            <p class="stat-title">{{ $title }}</p>
                            <div class="stat-value">{{ $summary[$key] ?? 0 }}</div>
                            <p class="stat-note">
                                @if ($key === 'borrowed')
                                    {{ $summary['overdue'] ?? 0 }} terlambat
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>
                {{-- Banner Info --}}
                <div class="page-banner">
                    {!! $renderIcon('info') !!}
                    <span>
                        Foto kondisi saat pengembalian <strong>WAJIB UNTUK BARANG</strong> dan tidak wajib untuk
                        ruangan.
                        Denda dan catatan kerusakan masuk ke riwayat transaksi.
                    </span>
                </div>
                {{-- Tabel Riwayat & Pengembalian --}}
                <section class="panel">
                    <form class="filters-bar" id="filterForm" method="GET"
                        action="{{ route('admin.pengembalian') }}">
                        <div class="search-wrap">
                            <span>
                                {!! $renderIcon('search') !!}
                            </span>
                            <input class="field-control" id="searchInput" type="search" name="search"
                                placeholder="Cari transaksi, NPM, atau aset..." value="{{ $search ?? '' }}"
                                aria-label="Cari transaksi" autocomplete="off">
                        </div>
                        <div class="select-wrap" style="flex:0 0 230px; width:230px; min-width:190px;">
                            <select class="field-control filter-select" id="statusFilter" name="status"
                                aria-label="Semua Status">
                                <option value="">Semua Status</option>
                                <option value="pending" @selected(($filterStatus ?? '') === 'pending')>Belum Disetujui</option>
                                <option value="approved" @selected(($filterStatus ?? '') === 'approved')>Disetujui</option>
                                <option value="rejected" @selected(($filterStatus ?? '') === 'rejected')>Ditolak</option>
                                <option value="borrowed" @selected(($filterStatus ?? '') === 'borrowed')>Masih Dipinjam</option>
                                <option value="overdue" @selected(($filterStatus ?? '') === 'overdue')>Terlambat</option>
                                <option value="returned" @selected(($filterStatus ?? '') === 'returned')>Dikembalikan</option>
                            </select>
                        </div>
                    </form>
                    <div class="table-scroller">
                        <table class="data-table" id="returnTable">
                            <thead>
                                <tr>
                                    <th>ID Transaksi</th>
                                    <th>Peminjam</th>
                                    <th>Barang / Ruangan</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Tanggal Pengembalian</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="returnTableBody">
                                @forelse ($rows as $r)
                                    @php
                                        $kode = $r['kode_peminjaman'] ?? $r['id'];
                                        $userName = $r['user']['nama'] ?? ($r['user']['name'] ?? '-');
                                        $userNim = $r['user']['nim'] ?? ($r['user']['npm'] ?? '-');
                                        $assetName = $r['asset']['nama'] ?? ($r['asset']['name'] ?? '-');
                                        $assetCode = $r['asset']['IC'] ?? ($r['asset']['code'] ?? '-');
                                        $assetType = $r['asset']['type'] ?? ($r['asset']['kind'] ?? 'barang');
                                        $catId = (int) ($r['asset']['category_id'] ?? 0);
                                        $catName = $r['asset']['category'] ?? '';
                                        $displayStatus = (string) ($r['displayStatus'] ?? ($r['status'] ?? ''));
                                        $rawStatus = (string) ($r['status'] ?? '');
                                        $statusText =
                                            $statusLabels[$displayStatus] ??
                                            ($statusLabels[$rawStatus] ?? $displayStatus);
                                        $inisial = collect(explode(' ', $userName))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn($n) => mb_strtoupper(mb_substr($n, 0, 1)))
                                            ->implode('');
                                        $thumbClass =
                                            $assetType === 'ruangan'
                                                ? 'blue'
                                                : ($catId === 2 || $catName === 'Multimedia'
                                                    ? 'purple'
                                                    : ($catId === 4 || $catName === 'Audio'
                                                        ? 'yellow'
                                                        : ''));
                                        $iconName =
                                            $assetType === 'ruangan'
                                                ? 'building'
                                                : ($catId === 4 || $catName === 'Audio'
                                                    ? 'mic'
                                                    : (str_contains(strtolower($assetName), 'kamera')
                                                        ? 'camera'
                                                        : (str_contains(strtolower($assetName), 'laptop')
                                                            ? 'laptop'
                                                            : 'box')));
                                        $searchHaystack = mb_strtolower(
                                            implode(
                                                ' ',
                                                array_filter([
                                                    (string) $kode,
                                                    (string) $userName,
                                                    (string) $userNim,
                                                    (string) $assetName,
                                                    (string) $assetCode,
                                                    (string) $statusText,
                                                ]),
                                            ),
                                        );
                                    @endphp
                                    <tr class="return-row" data-search="{{ $searchHaystack }}"
                                        data-status="{{ mb_strtolower($displayStatus) }}"
                                        data-raw-status="{{ mb_strtolower($rawStatus) }}">
                                        <td>
                                            <div class="cell-title">{{ $kode }}</div>
                                            <div class="cell-subtitle">
                                                {{ !empty($r['createdAt']) ? \Illuminate\Support\Carbon::parse($r['createdAt'])->locale('id')->translatedFormat('d M Y') : '—' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="cell-flex">
                                                <span class="user-avatar">{{ $inisial ?: 'US' }}</span>
                                                <div>
                                                    <div class="cell-title">{{ $userName }}</div>
                                                    <div class="cell-subtitle">{{ $userNim }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="cell-flex">
                                                <span
                                                    class="asset-thumb {{ $thumbClass }}">{!! $renderIcon($iconName) !!}</span>
                                                <div>
                                                    <div class="cell-title">{{ $assetName }}</div>
                                                    <div class="cell-subtitle">{{ $assetCode }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ !empty($r['due']) ? \Illuminate\Support\Carbon::parse($r['due'])->locale('id')->translatedFormat('d M Y • H:i') : '—' }}
                                        </td>
                                        <td>{{ !empty($r['returnInfo']['date']) ? \Illuminate\Support\Carbon::parse($r['returnInfo']['date'])->locale('id')->translatedFormat('d M Y • H:i') : '—' }}
                                        </td>
                                        <td>
                                            <span class="status {{ $r['displayStatus'] }}">{{ $statusText }}</span>
                                        </td>
                                        <td>{{ isset($r['returnInfo']) ? 'Rp ' . number_format((int) ($r['returnInfo']['fine'] ?? 0), 0, ',', '.') : '—' }}
                                        </td>
                                        <td>
                                            <div class="inline-actions">
                                                <button type="button" class="icon-btn"
                                                    data-open-modal="detail-{{ $r['id'] }}"
                                                    title="Detail transaksi" aria-label="Detail transaksi">
                                                    {!! $renderIcon('eye') !!}
                                                </button>
                                                @if ($r['status'] === 'returned' && isset($r['returnInfo']))
                                                    <button type="button" class="btn btn-xs btn-outline-edit"
                                                        data-open-modal="edit-return-{{ $r['id'] }}"
                                                        title="Edit Pengembalian">
                                                        {!! $renderIcon('edit') !!} Edit
                                                    </button>
                                                @endif
                                                @if ($r['status'] === 'returned')
                                                    <button type="button" class="icon-btn danger"
                                                        data-open-modal="delete-{{ $r['id'] }}"
                                                        title="Hapus Pengembalian" aria-label="Hapus Pengembalian">
                                                        {!! $renderIcon('trash') !!}
                                                    </button>
                                                @endif
                                                @if (in_array($r['status'], ['pending', 'borrowed']))
                                                    <button type="button" class="btn btn-xs btn-outline-edit"
                                                        data-open-modal="edit-{{ $r['id'] }}"
                                                        title="Edit Peminjaman">
                                                        {!! $renderIcon('edit') !!} Edit
                                                    </button>
                                                @endif
                                                @if ($r['status'] === 'borrowed')
                                                    <button type="button" class="btn btn-xs btn-soft"
                                                        data-open-modal="returnModal"
                                                        data-request-id="{{ $r['id'] }}">
                                                        Catat Kembali
                                                    </button>
                                                @endif
                                                @if ($r['status'] === 'pending')
                                                    <button type="button" class="icon-btn"
                                                        data-open-modal="approve-{{ $r['id'] }}" title="Setujui"
                                                        aria-label="Setujui">
                                                        {!! $renderIcon('check') !!}
                                                    </button>
                                                    <button type="button" class="icon-btn danger"
                                                        data-open-modal="reject-{{ $r['id'] }}" title="Tolak"
                                                        aria-label="Tolak">
                                                        {!! $renderIcon('x') !!}
                                                    </button>
                                                @endif
                                                @if ($r['status'] === 'approved')
                                                    <button type="button" class="btn btn-xs btn-soft"
                                                        data-open-modal="handover-{{ $r['id'] }}">
                                                        Serahkan
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="initialEmptyRow">
                                        <td colspan="8">
                                            <div class="empty-state">
                                                <h4>Data tidak ditemukan</h4>
                                                <p>Coba ubah filter atau tambahkan data baru.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                                <tr id="instantReturnEmpty" style="display:none;">
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon" aria-hidden="true">
                                                {!! $renderIcon('search') !!}
                                            </div>
                                            <h4>Data tidak ditemukan</h4>
                                            <p>Coba ubah filter atau tambahkan data baru</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>



                    <div class="toolbar-desc">
                        <span id="visibleReturnCount">{{ $rows->count() }}</span> transaksi ditampilkan. Hapus hanya
                        tersedia untuk transaksi yang sudah
                        dikembalikan.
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
    {{-- Modal: Catat Pengembalian --}}
    <div class="modal-layer" id="returnModal" hidden>
        <div class="modal-backdrop" data-close-modal></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="returnModalTitle">
            <div class="modal-header">
                <div>
                    <h2 id="returnModalTitle">CATAT PENGEMBALIAN</h2>
                </div>
                <button type="button" class="icon-button" data-close-modal aria-label="Tutup">
                    {!! $renderIcon('x') !!}
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.pengembalian.update') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="operation" value="return">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label" for="returnRequest">
                                Akun &amp; Barang yang Dikembalikan <span class="req-star">*</span>
                            </label>
                            <select class="field-control" name="requestId" id="returnRequest" required>
                                <option value="">List Peminjaman</option>
                                @foreach ($borrowed as $b)
                                    @php
                                        $bKode = $b['kode_peminjaman'] ?? $b['id'];
                                        $bUser = $b['user']['nama'] ?? ($b['user']['name'] ?? '-');
                                        $bAsset = $b['asset']['nama'] ?? ($b['asset']['name'] ?? '-');
                                    @endphp
                                    <option value="{{ $b['id'] }}">{{ $bKode }} &middot;
                                        {{ $bUser }} &middot;
                                        {{ $bAsset }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group full">
                            <label class="form-label" for="returnDate">Tanggal &amp; Waktu Pengembalian *</label>
                            <input class="field-control" id="returnDate" type="datetime-local" name="date"
                                value="{{ now('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="returnCondition">Kondisi Barang</label>
                            <select class="field-control" id="returnCondition" name="condition">
                                <option value="baik">Baik</option>
                                <option value="rusak ringan">Rusak Ringan</option>
                                <option value="rusak berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="returnFine">Denda (Rp)</label>
                            <input class="field-control" id="returnFine" name="fine" type="number"
                                min="0" max="1000000000" value="0" required>
                        </div>
                        <div class="form-group full">
                            <label class="form-label" for="returnNotes">Catatan Denda / Kerusakan</label>
                            <textarea class="field-control textarea" id="returnNotes" name="notes" maxlength="500"
                                placeholder="Catatan kondisi barang"></textarea>
                        </div>
                        <div class="form-group full">
                            <label class="form-label" for="returnPhoto">Foto Kondisi Saat Pengembalian</label>
                            <div class="file-upload">
                                {!! $renderIcon('camera') !!}
                                <div style="flex:1">
                                    <strong>Upload foto bukti pengembalian</strong>
                                    <small>WAJIB UNTUK BARANG, opsional untuk ruangan &bull; maksimal 8 MB</small>
                                    <input type="file" id="returnPhoto" name="returnPhoto"
                                        accept="image/png,image/jpeg,image/webp">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-light" data-close-modal>Batal</button>
                        <button type="submit" class="btn btn-primary" @disabled($borrowed->isEmpty())>
                            {!! $renderIcon('check') !!} Pengembalian
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
    {{-- Semua Modal Per Baris Transaksi --}}
    @foreach ($rows as $r)
        @php
            $kode = $r['kode_peminjaman'] ?? $r['id'];
            $userName = $r['user']['nama'] ?? ($r['user']['name'] ?? '-');
            $userNim = $r['user']['nim'] ?? ($r['user']['npm'] ?? '-');
            $assetName = $r['asset']['nama'] ?? ($r['asset']['name'] ?? '-');
            $assetType = $r['asset']['type'] ?? ($r['asset']['kind'] ?? 'barang');
            $ret = $r['returnInfo'] ?? [];
            $locked = $r['status'] === 'borrowed';
        @endphp
        {{-- Detail Transaksi --}}
        <div class="modal-layer" id="detail-{{ $r['id'] }}" hidden>
            <div class="modal-backdrop" data-close-modal></div>
            <section class="modal-panel" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow">RIWAYAT TRANSAKSI</div>
                        <h2>Detail Transaksi {{ $kode }}</h2>
                    </div>
                    <button type="button" class="icon-button" data-close-modal
                        aria-label="Tutup">{!! $renderIcon('x') !!}</button>
                </div>
                <div class="modal-body">
                    <div class="justify-between">
                        <span class="text-small muted">Dibuat {{ $r['createdAt'] ?: '—' }}</span>
                        <span
                            class="status {{ $r['displayStatus'] }}">{{ $statusLabels[$r['displayStatus']] ?? $r['displayStatus'] }}</span>
                    </div>
                    <div class="detail-section">
                        <h4>Informasi Peminjaman</h4>
                        <div class="detail-grid">
                            @foreach ([
        'Nama Peminjam' => $userName,
        'NPM / NIP' => $userNim,
        'Aset / Ruangan' => $assetName,
        'Jumlah' => $r['qty'],
        'Tanggal Mulai' => $r['start'] ?: '—',
        'Batas Kembali' => $r['due'] ?: '—',
        'Keperluan' => $r['notes'] ?: '—',
        'Alasan Penolakan' => $r['rejectionReason'] ?: '—',
    ] as $label => $value)
                                <div class="detail-field">
                                    <label>{{ $label }}</label>
                                    <strong>{{ $value }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if (isset($r['returnInfo']))
                        <div class="detail-section">
                            <h4>Informasi Pengembalian</h4>
                            <div class="detail-grid">
                                @foreach ([
        'Tanggal Pengembalian' => $ret['date'] ?: '—',
        'Kondisi' => $ret['condition'] ?: '—',
        'Denda' => 'Rp ' . number_format((int) ($ret['fine'] ?? 0), 0, ',', '.'),
        'Catatan' => $ret['notes'] ?: '—',
    ] as $label => $value)
                                    <div class="detail-field">
                                        <label>{{ $label }}</label>
                                        <strong>{{ $value }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="detail-section">
                        <h4>Dokumentasi</h4>
                        @foreach ([
        'asset' => ['Foto barang', $r['assetPhoto'] ?? ''],
        'handover' => ['Foto serah terima', $r['handoverPhoto'] ?? ''],
        'return' => ['Foto pengembalian', $ret['photo'] ?? ''],
    ] as $kind => [$label, $path])
                            <p class="form-label">{{ $label }}</p>
                            @if ($path)
                                <img class="evidence-preview"
                                    src="{{ route('admin.pengembalian.photo', ['id' => $r['id'], 'kind' => $kind]) }}"
                                    alt="{{ $label }}">
                            @else
                                <div class="no-evidence">Tidak ada foto</div>
                            @endif
                        @endforeach
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-light" type="button" data-close-modal>Tutup</button>
                    </div>
                </div>
            </section>
        </div>
        {{-- Edit Peminjaman --}}
        @if (in_array($r['status'], ['pending', 'borrowed']))
            <div class="modal-layer" id="edit-{{ $r['id'] }}" hidden>
                <div class="modal-backdrop" data-close-modal></div>
                <section class="modal-panel" role="dialog" aria-modal="true">
                    <div class="modal-header">
                        <div>
                            <div class="eyebrow">PEMBARUAN TRANSAKSI</div>
                            <h2>Edit Informasi Peminjaman</h2>
                        </div>
                        <button type="button" class="icon-button" data-close-modal
                            aria-label="Tutup">{!! $renderIcon('x') !!}</button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('admin.pengembalian.update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="operation" value="edit">
                            <input type="hidden" name="requestId" value="{{ $r['id'] }}">
                            <div class="hint-box">
                                {{ $kode }} &middot; {{ $userName }}<br>
                                {{ $locked ? 'Aset, jumlah, dan waktu mulai dikunci setelah serah terima.' : 'Admin dapat menyesuaikan aset, jumlah, periode dan keperluan.' }}
                            </div>
                            <div class="form-grid mt-20">
                                <div class="form-group full">
                                    <label class="form-label">Akun Peminjam
                                        <input class="field-control"
                                            value="{{ $userName }} &middot; {{ $userNim }}" readonly>
                                    </label>
                                </div>
                                <div class="form-group full">
                                    <label class="form-label">Barang / Ruangan
                                        @if ($locked)
                                            <input class="field-control" value="{{ $assetName }}" readonly>
                                            <input type="hidden" name="assetId" value="{{ $r['assetId'] }}">
                                        @else
                                            <select class="field-control" name="assetId" required>
                                                @foreach ($assets as $a)
                                                    @php
                                                        $kondisi =
                                                            $a['condition_status'] ?? ($a['condition'] ?? 'baik');
                                                        $labelAset = $a['nama'] ?? ($a['name'] ?? '-');
                                                    @endphp
                                                    @if ($kondisi === 'baik' || (string) $a['id'] === (string) $r['assetId'])
                                                        <option value="{{ $a['id'] }}"
                                                            @selected((string) $a['id'] === (string) $r['assetId'])>{{ $labelAset }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        @endif
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Mulai Pinjam
                                        <input class="field-control" type="datetime-local" name="start"
                                            value="{{ $r['start'] }}" @readonly($locked) required>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Batas Pengembalian
                                        <input class="field-control" type="datetime-local" name="due"
                                            value="{{ $r['due'] }}" required>
                                    </label>
                                </div>
                                <div class="form-group full">
                                    <label class="form-label">Jumlah
                                        <input class="field-control" type="number" name="qty" min="1"
                                            value="{{ $r['qty'] }}" @readonly($locked) required>
                                    </label>
                                </div>
                                <div class="form-group full">
                                    <label class="form-label">Keperluan / Catatan Peminjaman
                                        <textarea class="field-control textarea" name="notes" maxlength="400">{{ $r['notes'] ?? '' }}</textarea>
                                    </label>
                                </div>
                                @unless ($locked)
                                    <div class="form-group full">
                                        <label class="form-label">Foto Barang yang Dipinjam
                                            <input class="field-control" type="file" name="assetPhoto"
                                                accept="image/png,image/jpeg,image/webp">
                                        </label>
                                        <p class="form-hint">WAJIB UNTUK BARANG jika belum ada foto atau aset berubah.</p>
                                    </div>
                                @endunless
                            </div>
                            <div class="form-actions">
                                <button type="button" class="btn btn-light" data-close-modal>Batal</button>
                                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        @endif
        {{-- Aksi Approve / Reject / Handover / Delete --}}
        @foreach ([
        'approve' => ['pending', 'Setujui Pengajuan'],
        'reject' => ['pending', 'Tolak Pengajuan'],
        'handover' => ['approved', 'Serah Terima Aset'],
        'delete' => ['returned', 'Hapus Pengembalian'],
    ] as $operation => [$requiredStatus, $title])
            @if ($r['status'] === $requiredStatus)
                <div class="modal-layer" id="{{ $operation }}-{{ $r['id'] }}" hidden>
                    <div class="modal-backdrop" data-close-modal></div>
                    <section class="modal-panel" role="dialog" aria-modal="true">
                        <div class="modal-header">
                            <div>
                                <div class="eyebrow">KONFIRMASI TRANSAKSI</div>
                                <h2>{{ $title }}</h2>
                            </div>
                            <button type="button" class="icon-button" data-close-modal
                                aria-label="Tutup">{!! $renderIcon('x') !!}</button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="{{ route('admin.pengembalian.update') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="operation" value="{{ $operation }}">
                                <input type="hidden" name="requestId" value="{{ $r['id'] }}">
                                <div class="hint-box">{{ $kode }} &middot; {{ $userName }} &middot;
                                    {{ $assetName }}
                                </div>
                                @if ($operation === 'reject')
                                    <div class="form-group full mt-20">
                                        <label class="form-label">Alasan Penolakan
                                            <textarea class="field-control textarea" name="reason" required minlength="8" maxlength="500"></textarea>
                                        </label>
                                    </div>
                                @endif
                                @if ($operation === 'handover')
                                    <div class="form-group full mt-20">
                                        <label class="form-label">Foto Bukti Serah Terima
                                            <input class="field-control" type="file" name="handoverPhoto"
                                                accept="image/png,image/jpeg,image/webp" @required($assetType === 'barang')>
                                        </label>
                                        <p class="form-hint">Maksimal 8 MB. Wajib untuk barang.</p>
                                    </div>
                                @endif
                                @if ($operation === 'delete')
                                    <p class="mt-20">Apakah Anda yakin ingin menghapus transaksi ini? Data yang
                                        dihapus tidak dapat dikembalikan.</p>
                                @endif
                                <div class="form-actions">
                                    <button type="button" class="btn btn-light" data-close-modal>Batal</button>
                                    <button type="submit"
                                        class="btn {{ $operation === 'delete' ? 'btn-danger' : 'btn-primary' }}">
                                        {{ $operation === 'delete' ? 'Hapus Permanen' : 'Konfirmasi' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </section>
                </div>
            @endif
        @endforeach
        {{-- Edit Pengembalian Selesai --}}
        @if ($r['status'] === 'returned' && isset($r['returnInfo']))
            <div class="modal-layer" id="edit-return-{{ $r['id'] }}" hidden>
                <div class="modal-backdrop" data-close-modal></div>
                <section class="modal-panel" role="dialog" aria-modal="true"
                    aria-labelledby="editReturnTitle-{{ $r['id'] }}">
                    <div class="modal-header">
                        <div>
                            <div class="eyebrow">PEMBARUAN TRANSAKSI</div>
                            <h2 id="editReturnTitle-{{ $r['id'] }}">Edit Pengembalian</h2>
                        </div>
                        <button type="button" class="icon-button" data-close-modal
                            aria-label="Tutup">{!! $renderIcon('x') !!}</button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('admin.pengembalian.update') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="operation" value="edit_return">
                            <input type="hidden" name="requestId" value="{{ $r['id'] }}">
                            <div class="hint-box">
                                {{ $kode }} &middot; {{ $userName }}<br>
                                {{ $assetName }}
                            </div>
                            <div class="form-grid mt-20">
                                <div class="form-group full">
                                    <label class="form-label" for="editReturnUser-{{ $r['id'] }}">Nama
                                        Peminjam</label>
                                    <input class="field-control" id="editReturnUser-{{ $r['id'] }}"
                                        type="text" value="{{ $userName }}" readonly>
                                </div>
                                <div class="form-group full">
                                    <label class="form-label" for="editReturnAsset-{{ $r['id'] }}">Barang /
                                        Ruangan</label>
                                    <input class="field-control" id="editReturnAsset-{{ $r['id'] }}"
                                        type="text" value="{{ $assetName }}" readonly>
                                </div>
                                <div class="form-group full">
                                    <label class="form-label" for="editReturnDate-{{ $r['id'] }}">
                                        Tanggal Pengembalian <span class="req-star">*</span>
                                    </label>
                                    <input class="field-control" id="editReturnDate-{{ $r['id'] }}"
                                        type="datetime-local" name="date"
                                        value="{{ $ret['date'] ?? now('Asia/Jakarta')->format('Y-m-d\TH:i') }}"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="editReturnCondition-{{ $r['id'] }}">Kondisi
                                        Barang</label>
                                    <select class="field-control" id="editReturnCondition-{{ $r['id'] }}"
                                        name="condition">
                                        @foreach (['baik' => 'Baik', 'rusak ringan' => 'Rusak Ringan', 'rusak berat' => 'Rusak Berat'] as $val => $text)
                                            <option value="{{ $val }}" @selected(($ret['condition'] ?? 'baik') === $val)>
                                                {{ $text }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="editReturnFine-{{ $r['id'] }}">Denda
                                        (Rp)</label>
                                    <input class="field-control" id="editReturnFine-{{ $r['id'] }}"
                                        name="fine" type="number" min="0" max="1000000000"
                                        value="{{ (int) ($ret['fine'] ?? 0) }}" required>
                                </div>
                                <div class="form-group full">
                                    <label class="form-label" for="editReturnNotes-{{ $r['id'] }}">Catatan
                                        Pengembalian</label>
                                    <textarea class="field-control textarea" id="editReturnNotes-{{ $r['id'] }}" name="notes" maxlength="500"
                                        placeholder="Catatan kondisi barang">{{ $ret['notes'] ?? '' }}</textarea>
                                </div>
                                <div class="form-group full">
                                    <label class="form-label" for="editReturnPhoto-{{ $r['id'] }}">Ganti Foto
                                        Pengembalian</label>
                                    <div class="file-upload">
                                        {!! $renderIcon('camera') !!}
                                        <div style="flex:1">
                                            <strong>Upload foto bukti pengembalian</strong>
                                            <small>Kosongkan jika tidak ingin mengganti foto sebelumnya. Maksimal 8
                                                MB.</small>
                                            <input type="file" id="editReturnPhoto-{{ $r['id'] }}"
                                                name="returnPhoto" accept="image/png,image/jpeg,image/webp">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="btn btn-light" data-close-modal>Batal</button>
                                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        @endif
    @endforeach
    <div id="toastStack" class="toast-stack" aria-live="polite"></div>
    @if (session('success') || $errors->any())
        <div id="flashToastData" data-success="{{ session('success') }}" data-error="{{ $errors->first() }}"
            hidden></div>
    @endif
    <script src="{{ asset('js/pengembalian.js') }}" defer></script>
    <script src="{{ asset('js/sidebar-icons.js') }}" defer></script>
</body>

</html>
