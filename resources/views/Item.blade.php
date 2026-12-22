@php
    // Ubah ke 'admin' atau 'mahasiswa' untuk meninjau 2 sisi tampilan
    $role = 'admin';
@endphp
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
            <main id="pageContent" class="page-content" tabindex="-1">
                <div class="page-heading">
                    <div>
                        <div class="eyebrow">INVENTARIS KAMPUS</div>
                        <h1>Katalog Aset &amp; Ruangan</h1>
                        <p>Daftarkan, pantau stok, dan perbarui kondisi semua item kampus.</p>
                    </div>
                    @if ($role === 'admin')
                        <div class="page-actions">
                            <button type="button" id="btnBukaTambahItem" class="btn btn-primary">
                                <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                <span>Tambah Aset / Ruangan</span>
                            </button>
                        </div>
                    @endif
                </div>
                @if ($errors->any())
                    <div class="form-alert error mb-20" role="alert">
                        <strong>Periksa kembali isian form:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="page-banner">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>
                        Ketersediaan dihitung berdasarkan stok dikurangi reservasi disetujui dan barang yang belum
                        dikembalikan. Untuk ruangan, sistem mencegah jadwal yang bertabrakan.
                    </span>
                </div>
                <div class="panel">
                    <form action="{{ route('items.index') }}" method="GET" id="formFilterKatalog"
                        class="filters-bar">
                        <div class="search-wrap">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="search" name="search" value="{{ request('search') }}"
                                class="field-control" placeholder="Cari nama atau kode aset..."
                                aria-label="Cari nama atau kode aset">
                        </div>
                        <select name="category_id" class="field-control filter-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <select name="availability" class="field-control filter-select">
                            <option value="">Semua Ketersediaan</option>
                            <option value="Tersedia" {{ request('availability') === 'Tersedia' ? 'selected' : '' }}>
                                Tersedia</option>
                            <option value="Terbatas" {{ request('availability') === 'Terbatas' ? 'selected' : '' }}>
                                Terbatas</option>
                            <option value="Perawatan" {{ request('availability') === 'Perawatan' ? 'selected' : '' }}>
                                Perawatan</option>
                        </select>
                    </form>
                    <p class="toolbar-desc">
                        Menampilkan <strong id="visibleItemCount">{{ $items->count() }}</strong> dari
                        {{ $totalAllItems }} jenis item dan ruangan.
                    </p>
                </div>
                <div class="catalog-grid">
                    @forelse($items as $item)
                        @php
                            $isMaintenance = $item->condition_status !== 'baik';
                            $isBorrowedOut = !$isMaintenance && (int) $item->stock_available === 0;
                            $isLimited =
                                !$isMaintenance &&
                                !$isBorrowedOut &&
                                (int) $item->stock_available < (int) $item->stock_total;
                            $statusLabel = $isMaintenance ? 'Perawatan' : ($isBorrowedOut ? 'Dipinjam' : 'Tersedia');
                            $statusClass = $isMaintenance ? 'maintenance' : ($isBorrowedOut ? 'borrowed' : 'available');
                            $availabilityFilterValue = $isMaintenance
                                ? 'Perawatan'
                                : ($isLimited
                                    ? 'Terbatas'
                                    : 'Tersedia');
                            $photoTone = $item->type === 'ruangan' ? 'blue' : '';
                            $updateUrl = route('items.update', $item);
                            $deleteUrl = route('items.destroy', $item);
                            $photoUrl = $item->photo_path ? Storage::url($item->photo_path) : '';
                        @endphp
                        <article class="asset-card" data-category-id="{{ $item->category_id }}"
                            data-availability="{{ $availabilityFilterValue }}">
                            <div class="asset-photo {{ $photoTone }}">
                                <span class="asset-tag">{{ $item->category->name ?? 'Umum' }}</span>
                                @if ($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="{{ $item->name }}">
                                @else
                                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.6"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                        </path>
                                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                    </svg>
                                @endif
                            </div>
                            <div class="asset-card-body">
                                <div class="asset-card-head">
                                    <div>
                                        <h3>{{ $item->nama ?? $item->name }}</h3>
                                        <div class="asset-code">{{ $item->IC ?? $item->code }} &middot;
                                            {{ $item->location }}
                                        </div>
                                    </div>
                                    <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
                                </div>
                                <p class="asset-desc">
                                    {{ $item->specifications ?: 'Tidak ada deskripsi tambahan.' }}
                                </p>
                                <div class="asset-card-bottom">
                                    <div class="asset-stock">
                                        <strong>{{ $item->stock_available }}</strong> / {{ $item->stock_total }}
                                        {{ $item->type === 'ruangan' ? 'ruang tersedia' : 'unit tersedia' }}
                                    </div>
                                    <div class="asset-card-actions">
                                        <button type="button" class="icon-btn btn-detail-item" title="Detail"
                                            data-name="{{ $item->nama ?? $item->name }}"
                                            data-code="{{ $item->IC ?? $item->code }}"
                                            data-category="{{ $item->category->name ?? 'Umum' }}"
                                            data-category-id="{{ $item->category_id }}"
                                            data-type="{{ $item->type }}"
                                            data-stock-available="{{ $item->stock_available }}"
                                            data-stock-total="{{ $item->stock_total }}"
                                            data-location="{{ $item->location }}"
                                            data-specifications="{{ $item->specifications }}"
                                            data-condition="{{ $item->condition_status }}"
                                            data-status-label="{{ $statusLabel }}"
                                            data-photo-url="{{ $photoUrl }}"
                                            data-update-url="{{ $updateUrl }}">
                                            <svg class="icon" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </button>
                                        @if ($role === 'admin')
                                            <button type="button" class="icon-btn btn-edit-item" title="Edit"
                                                data-name="{{ $item->nama ?? $item->name }}"
                                                data-code="{{ $item->IC ?? $item->code }}"
                                                data-category-id="{{ $item->category_id }}"
                                                data-type="{{ $item->type }}"
                                                data-stock-total="{{ $item->stock_total }}"
                                                data-location="{{ $item->location }}"
                                                data-specifications="{{ $item->specifications }}"
                                                data-condition="{{ $item->condition_status }}"
                                                data-update-url="{{ $updateUrl }}">
                                                <svg class="icon" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path
                                                        d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <form action="{{ $deleteUrl }}" method="POST"
                                                style="display: inline;"
                                                onsubmit="return confirm('Hapus item {{ addslashes($item->nama ?? $item->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn danger" title="Hapus">
                                                    <svg class="icon" xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-primary btn-xs">Pinjam</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="panel" style="grid-column: 1 / -1;">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                        </path>
                                    </svg>
                                </div>
                                <h4>Belum ada data item atau ruangan</h4>
                                <p>Tidak ada item atau ruangan yang sesuai dengan filter atau pencarian saat ini.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </main>
            <footer class="app-footer">
                <span>Pinjemin — Sistem Inventaris &amp; Peminjaman Kampus</span>
                <span>Sistem Peminjaman Kampus</span>
            </footer>
        </div>
    </div>
    <div class="mobile-backdrop" id="mobileBackdrop" hidden></div>
    @if ($role === 'admin')
        <div id="drawerTambahItem" class="modal-layer" hidden>
            <div class="modal-backdrop"></div>
            <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="titleTambahItem">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow">PENGELOLAAN INVENTARIS</div>
                        <h2 id="titleTambahItem">Tambah Item / Ruangan</h2>
                    </div>
                    <button type="button" class="icon-btn btn-close-drawer" aria-label="Tutup">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form id="formTambahItem" action="{{ route('items.store') }}" method="POST"
                    enctype="multipart/form-data"
                    style="display: flex; flex-direction: column; flex: 1; overflow: hidden;">
                    @csrf
                    <div class="modal-body">
                        <div class="form-grid">
                            <div class="form-group full">
                                <label class="form-label">Nama Item / Ruangan <span class="req-star">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="field-control" placeholder="Contoh: Proyektor Epson EB-X06" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis <span class="req-star">*</span></label>
                                <select name="type" class="field-control" id="selectJenisItem" required>
                                    <option value="barang" {{ old('type', 'barang') === 'barang' ? 'selected' : '' }}>
                                        Barang</option>
                                    <option value="ruangan" {{ old('type') === 'ruangan' ? 'selected' : '' }}>
                                        Ruangan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kategori</label>
                                <select name="category_id" class="field-control">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jumlah Stok <span class="req-star">*</span></label>
                                <input type="number" name="stock_total" class="field-control" id="inputStokItem"
                                    value="{{ old('stock_total', 1) }}" min="1" required>
                                <span class="form-hint">Untuk ruangan, stok otomatis menjadi 1.</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kondisi</label>
                                <select name="condition_status" class="field-control">
                                    <option value="baik"
                                        {{ old('condition_status', 'baik') === 'baik' ? 'selected' : '' }}>Baik /
                                        Layak Pinjam</option>
                                    <option value="perawatan"
                                        {{ old('condition_status') === 'perawatan' ? 'selected' : '' }}>Perawatan
                                    </option>
                                    <option value="rusak"
                                        {{ old('condition_status') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                                </select>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Lokasi Penyimpanan <span class="req-star">*</span></label>
                                <input type="text" name="location" value="{{ old('location') }}"
                                    class="field-control" placeholder="Contoh: Gedung A Lantai 2" required>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Spesifikasi / Deskripsi</label>
                                <textarea name="specifications" class="field-control textarea" rows="3"
                                    placeholder="Spesifikasi, fasilitas, atau ketentuan peminjaman">{{ old('specifications') }}</textarea>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Foto Item / Ruangan</label>
                                <label class="file-upload">
                                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="17 8 12 3 7 8"></polyline>
                                        <line x1="12" y1="3" x2="12" y2="15"></line>
                                    </svg>
                                    <div>
                                        <strong>Pilih foto item (opsional)</strong>
                                        <small>JPG / PNG / WebP &bull; maks. 8 MB</small>
                                        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-light btn-close-drawer">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Item</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
    <div id="drawerDetailItem" class="modal-layer" hidden>
        <div class="modal-backdrop"></div>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="titleDetailItem">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">INFORMASI ITEM</div>
                    <h2 id="titleDetailItem">Detail Item / Ruangan</h2>
                </div>
                <button type="button" class="icon-btn btn-close-drawer" aria-label="Tutup">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <img id="viewFotoItem" src="" alt="Foto Item" class="evidence-preview" hidden>
                <div id="viewPlaceholderFoto" class="no-evidence">Tidak ada foto item</div>
                <div class="justify-between mt-20">
                    <h3 class="mt-0 mb-0" id="viewNamaItem">-</h3>
                    <span class="status available" id="viewStatusItem">Tersedia</span>
                </div>
                <div class="detail-grid">
                    <div class="detail-field">
                        <label>Kode</label>
                        <strong id="viewKodeItem">-</strong>
                    </div>
                    <div class="detail-field">
                        <label>Kategori</label>
                        <strong id="viewKategoriItem">-</strong>
                    </div>
                    <div class="detail-field">
                        <label>Jenis</label>
                        <strong id="viewJenisItem">-</strong>
                    </div>
                    <div class="detail-field">
                        <label>Stok Tersedia Saat Ini</label>
                        <strong id="viewStokItem">-</strong>
                    </div>
                    <div class="detail-field full">
                        <label>Lokasi</label>
                        <strong id="viewLokasiItem">-</strong>
                    </div>
                    <div class="detail-field full">
                        <label>Spesifikasi / Keterangan</label>
                        <strong id="viewSpesifikasiItem">-</strong>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-light btn-close-drawer">Tutup</button>
                    @if ($role === 'admin')
                        <button type="button" id="btnEditDariDetail" class="btn btn-primary">Edit Item</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if ($role === 'admin')
        <div id="drawerEditItem" class="modal-layer" hidden>
            <div class="modal-backdrop"></div>
            <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="titleEditItem">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow">PENGELOLAAN INVENTARIS</div>
                        <h2 id="titleEditItem">Edit Item / Ruangan</h2>
                    </div>
                    <button type="button" class="icon-btn btn-close-drawer" aria-label="Tutup">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form id="formEditItem" action="" method="POST" enctype="multipart/form-data"
                    style="display: flex; flex-direction: column; flex: 1; overflow: hidden;">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-grid">
                            <div class="form-group full">
                                <label class="form-label">Nama Item / Ruangan <span class="req-star">*</span></label>
                                <input type="text" name="name" class="field-control" id="editNamaItem"
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis <span class="req-star">*</span></label>
                                <select name="type" class="field-control" id="editJenisItem" required>
                                    <option value="barang">Barang</option>
                                    <option value="ruangan">Ruangan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kategori</label>
                                <select name="category_id" class="field-control" id="editKategoriItem">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jumlah Stok <span class="req-star">*</span></label>
                                <input type="number" name="stock_total" class="field-control" id="editStokItem"
                                    min="1" required>
                                <span class="form-hint">Untuk ruangan, stok otomatis menjadi 1.</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kondisi</label>
                                <select name="condition_status" id="createConditionStatus" class="field-control"
                                    required>
                                    <option value="baik" selected>Baik</option>
                                    <option value="perawatan">Perawatan</option>
                                    <option value="rusak">Rusak</option>
                                </select>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Lokasi Penyimpanan <span class="req-star">*</span></label>
                                <input type="text" name="location" class="field-control" id="editLokasiItem"
                                    required>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Spesifikasi / Deskripsi</label>
                                <textarea name="specifications" class="field-control textarea" id="editSpesifikasiItem" rows="3"></textarea>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Foto Item / Ruangan</label>
                                <label class="file-upload">
                                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="17 8 12 3 7 8"></polyline>
                                        <line x1="12" y1="3" x2="12" y2="15"></line>
                                    </svg>
                                    <div>
                                        <strong>Ganti foto item (opsional)</strong>
                                        <small>JPG / PNG / WebP &bull; maks. 8 MB</small>
                                        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-light btn-close-drawer">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
    <div id="drawerBantuan" class="modal-layer" hidden>
        <div class="modal-backdrop"></div>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="titleBantuan">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">BANTUAN</div>
                    <h2 id="titleBantuan">Panduan Katalog Item</h2>
                </div>
                <button type="button" class="icon-btn btn-close-drawer" aria-label="Tutup">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <ul class="help-list">
                    <li>Gunakan kolom pencarian atau dropdown kategori dan ketersediaan untuk menyaring daftar item.
                    </li>
                    <li>Jika memilih jenis <strong>Ruangan</strong>, jumlah stok dikunci menjadi <strong>1</strong>.
                    </li>
                    <li>Ubah kondisi menjadi <strong>Perawatan</strong> atau <strong>Rusak</strong> jika item tidak
                        layak
                        dipinjamkan sementara.</li>
                </ul>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary btn-close-drawer">Mengerti</button>
                </div>
            </div>
        </div>
    </div>
    @if (session('success') || session('error'))
        <div class="toast-stack" id="toastStack">
            @if (session('success'))
                <div class="toast" role="status" aria-live="polite">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="9 12 11 14 15 10"></polyline>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="toast error" role="alert" aria-live="assertive">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                        </path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif
    <script src="{{ asset('js/item.js') }}" defer></script>
    <script src="{{ asset('js/sidebar-icons.js') }}" defer></script>
</body>

</html>
