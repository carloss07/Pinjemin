<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#0b2459" />
    <meta name="description" content="Pinjemin — panel admin inventaris dan peminjaman barang serta ruangan kampus." />
    <title>User Management — Pinjemin Admin</title>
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
        <path d="M12 5v14M5 12h14"></path>
    </svg>',
                'search'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="7"></circle>
        <path d="m20 20-4-4"></path>
    </svg>',
                'eye'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"></path>
        <circle cx="12" cy="12" r="3"></circle>
    </svg>',
                'edit'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m15 5 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z"></path>
    </svg>',
                'trash'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 10v7M14 10v7"></path>
    </svg>',
                'check'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m4 12 5 5L20 6"></path>
    </svg>',
                'x'
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 5 19 19M19 5 5 19"></path>
    </svg>',
                default
                    => '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4"></circle>
    </svg>',
            };
        };
        $cari = $cari ?? request('cari', '');
        $filterRole = $filterRole ?? request('role', '');
        $filterStatus = $filterStatus ?? request('status', '');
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
            <main id="pageContent" class="page-content" tabindex="-1" aria-live="polite">
                <div class="page-heading">
                    <div>
                        <div class="eyebrow">ADMINISTRASI PENGGUNA</div>
                        <h1>User Management</h1>
                        <p class="text-muted">Kelola akun mahasiswa, staf, dan administrator kampus.</p>
                    </div>
                    <div class="page-actions">
                        <button type="button" class="btn btn-primary" data-open-modal="modalTambahUser">
                            {!! $renderIcon('plus') !!}
                            Tambah Pengguna
                        </button>
                    </div>
                </div>
                <section class="panel">
                    <form id="userFilterForm" class="filters-bar" method="GET" action="{{ url('/Mahasiswa') }}">
                        <div class="search-wrap" style="flex:1 1 auto; min-width:220px;">
                            {!! $renderIcon('search') !!}
                            <input id="userSearchInput" class="field-control" type="search" name="cari"
                                placeholder="Cari nama, NIM/NPM, atau email..." value="{{ $cari }}"
                                aria-label="Cari nama atau NPM">
                        </div>
                        <select id="userRoleFilter" class="field-control filter-select" name="role"
                            aria-label="Semua Peran" style="flex:0 0 180px; width:180px; min-width:160px;">
                            <option value="">Semua Peran</option>
                            <option value="admin" @selected($filterRole === 'admin')>Admin</option>
                            <option value="mahasiswa" @selected($filterRole === 'mahasiswa')>Mahasiswa</option>
                        </select>
                        <select id="userStatusFilter" class="field-control filter-select" name="status"
                            aria-label="Semua Status" style="flex:0 0 180px; width:180px; min-width:160px;">
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected($filterStatus === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected($filterStatus === 'nonaktif')>Nonaktif</option>
                        </select>
                        @if ($cari !== '' || $filterRole !== '' || $filterStatus !== '')
                            <a href="{{ url('/Mahasiswa') }}" class="btn btn-light"
                                style="flex:0 0 auto; white-space:nowrap;">Reset</a>
                        @endif
                    </form>
                    <div class="table-scroller">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nama Pengguna</th>
                                    <th>NPM / NIP</th>
                                    <th>Email</th>
                                    <th>Peran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $u)
                                    @php
                                        $uid = is_array($u) ? $u['id'] : $u->id;
                                        $nim = is_array($u) ? $u['nim'] ?? '-' : $u->nim ?? '-';
                                        $nama = is_array($u) ? $u['nama'] ?? '-' : $u->nama ?? '-';
                                        $email = is_array($u) ? $u['email'] ?? '-' : $u->email ?? '-';
                                        $role = is_array($u) ? $u['role'] ?? 'mahasiswa' : $u->role ?? 'mahasiswa';
                                        $status = is_array($u) ? $u['status'] ?? 'aktif' : $u->status ?? 'aktif';
                                        $inisial = collect(explode(' ', $nama))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn($n) => mb_strtoupper(mb_substr($n, 0, 1)))
                                            ->implode('');
                                    @endphp
                                    <tr data-user-row data-role="{{ strtolower($role) }}"
                                        data-status="{{ strtolower($status) }}">

                                        <td>
                                            <div class="cell-flex">
                                                <span class="user-avatar">{{ $inisial ?: 'MH' }}</span>
                                                <div>
                                                    <div class="cell-title">{{ $nama }}</div>
                                                    <div class="muted" style="font-size:12px;">{{ $nim }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="cell-title">{{ $nim }}</div>
                                        </td>
                                        <td>{{ $email ?: '-' }}</td>
                                        <td>{{ ucfirst($role) }}</td>
                                        <td>
                                            @if ($status === 'aktif')
                                                <span class="status approved">Aktif</span>
                                            @else
                                                <span class="status overdue">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="inline-actions">
                                                <button type="button" class="icon-btn"
                                                    data-open-modal="detail-user-{{ $uid }}"
                                                    title="Detail pengguna" aria-label="Detail pengguna">
                                                    {!! $renderIcon('eye') !!}
                                                </button>
                                                <button type="button" class="icon-btn"
                                                    data-open-modal="edit-user-{{ $uid }}"
                                                    title="Edit pengguna" aria-label="Edit pengguna">
                                                    {!! $renderIcon('edit') !!}
                                                </button>
                                                <button type="button" class="icon-btn danger"
                                                    data-open-modal="delete-user-{{ $uid }}"
                                                    title="Hapus pengguna" aria-label="Hapus pengguna">
                                                    {!! $renderIcon('trash') !!}
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <h4>Data pengguna tidak ditemukan</h4>
                                                <p>Coba ubah kata kunci pencarian atau filter peran maupun status.</p>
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

    {{-- Modal Tambah Pengguna --}}
    <div class="modal-layer" id="modalTambahUser" hidden>
        <div class="modal-backdrop" data-close-modal></div>
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTambahUserTitle">
            <div class="modal-header">
                <div>
                    <div class="eyebrow">PENGELOLAAN AKUN</div>
                    <h2 id="modalTambahUserTitle">Tambah Pengguna</h2>
                </div>
                <button type="button" class="icon-button" data-close-modal aria-label="Tutup">
                    {!! $renderIcon('x') !!}
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ url('/Mahasiswa') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label" for="addNama">Nama Lengkap <span
                                    class="req-star">*</span></label>
                            <input class="field-control" id="addNama" type="text" name="nama"
                                value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="addNim">NPM / NIP <span
                                    class="req-star">*</span></label>
                            <input class="field-control" id="addNim" type="text" name="nim"
                                value="{{ old('nim') }}" placeholder="Contoh: 2531001" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="addTelepon">Nomor Telepon</label>
                            <input class="field-control" id="addTelepon" type="text" name="telepon"
                                value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group full">
                            <label class="form-label" for="addEmail">Email <span class="req-star">*</span></label>
                            <input class="field-control" id="addEmail" type="email" name="email"
                                value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="addRole">Peran <span class="req-star">*</span></label>
                            <select class="field-control" id="addRole" name="role" required>
                                <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="addStatus">Status Akun</label>
                            <select class="field-control" id="addStatus" name="status" required>
                                <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label class="form-label" for="addProdi">Program Studi / Unit Kerja</label>
                            <input class="field-control" id="addProdi" type="text" name="prodi"
                                value="{{ old('prodi') }}" placeholder="Sistem Informasi / BAAK">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-light" data-close-modal>Batal</button>
                        <button type="submit" class="btn btn-primary">
                            {!! $renderIcon('check') !!}
                            Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    {{-- Modal Detail, Edit, dan Hapus Per Pengguna --}}
    @foreach ($users ?? [] as $u)
        @php
            $uid = is_array($u) ? $u['id'] : $u->id;
            $nim = is_array($u) ? $u['nim'] ?? '-' : $u->nim ?? '-';
            $nama = is_array($u) ? $u['nama'] ?? '-' : $u->nama ?? '-';
            $telepon = is_array($u) ? $u['telepon'] ?? '-' : $u->telepon ?? '-';
            $email = is_array($u) ? $u['email'] ?? '-' : $u->email ?? '-';
            $prodi = is_array($u) ? $u['prodi'] ?? '-' : $u->prodi ?? '-';
            $role = is_array($u) ? $u['role'] ?? 'mahasiswa' : $u->role ?? 'mahasiswa';
            $status = is_array($u) ? $u['status'] ?? 'aktif' : $u->status ?? 'aktif';
            $jumlahPinjam = is_array($u) ? $u['peminjaman_count'] ?? 0 : $u->peminjaman_count ?? 0;
            $inisial = collect(explode(' ', $nama))
                ->filter()
                ->take(2)
                ->map(fn($n) => mb_strtoupper(mb_substr($n, 0, 1)))
                ->implode('');
        @endphp

        {{-- Detail Pengguna --}}
        <div class="modal-layer" id="detail-user-{{ $uid }}" hidden>
            <div class="modal-backdrop" data-close-modal></div>
            <section class="modal-panel" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow">PROFIL AKUN</div>
                        <h2>Detail Pengguna</h2>
                    </div>
                    <button type="button" class="icon-button" data-close-modal aria-label="Tutup">
                        {!! $renderIcon('x') !!}
                    </button>
                </div>
                <div class="modal-body">
                    <div class="cell-flex" style="margin-bottom:20px; gap:14px;">
                        <span class="user-avatar"
                            style="width:48px; height:48px; font-size:16px;">{{ $inisial ?: 'MH' }}</span>
                        <div>
                            <h3 style="margin:0 0 6px;">{{ $nama }}</h3>
                            @if ($status === 'aktif')
                                <span class="status approved">Aktif</span>
                            @else
                                <span class="status overdue">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="detail-grid">
                        <div class="detail-field"><label>NPM / NIP</label><strong>{{ $nim }}</strong></div>
                        <div class="detail-field"><label>Peran</label><strong>{{ ucfirst($role) }}</strong></div>
                        <div class="detail-field full"><label>Email</label><strong>{{ $email ?: '-' }}</strong></div>
                        <div class="detail-field"><label>Telepon</label><strong>{{ $telepon ?: '-' }}</strong></div>
                        <div class="detail-field"><label>Program Studi /
                                Unit</label><strong>{{ $prodi ?: '-' }}</strong></div>
                        <div class="detail-field full"><label>Riwayat Transaksi</label><strong>{{ $jumlahPinjam }}
                                peminjaman</strong></div>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-light" data-close-modal>Tutup</button>
                        <button type="button" class="btn btn-primary" data-close-modal
                            data-open-modal="edit-user-{{ $uid }}">Edit Profil</button>
                    </div>
                </div>
            </section>
        </div>

        {{-- Edit Pengguna --}}
        <div class="modal-layer" id="edit-user-{{ $uid }}" hidden>
            <div class="modal-backdrop" data-close-modal></div>
            <section class="modal-panel" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow">PENGELOLAAN AKUN</div>
                        <h2>Edit Pengguna</h2>
                    </div>
                    <button type="button" class="icon-button" data-close-modal aria-label="Tutup">
                        {!! $renderIcon('x') !!}
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ url('/Mahasiswa/' . $uid) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-grid">
                            <div class="form-group full">
                                <label class="form-label">Nama Lengkap <span class="req-star">*</span>
                                    <input class="field-control" type="text" name="nama"
                                        value="{{ $nama }}" required>
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">NPM / NIP <span class="req-star">*</span>
                                    <input class="field-control" type="text" name="nim"
                                        value="{{ $nim }}" required>
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nomor Telepon
                                    <input class="field-control" type="text" name="telepon"
                                        value="{{ $telepon === '-' ? '' : $telepon }}" placeholder="08xxxxxxxxxx">
                                </label>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Email <span class="req-star">*</span>
                                    <input class="field-control" type="email" name="email"
                                        value="{{ $email === '-' ? '' : $email }}" required>
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Peran <span class="req-star">*</span>
                                    <select class="field-control" name="role" required>
                                        <option value="mahasiswa" @selected($role === 'mahasiswa')>Mahasiswa</option>
                                        <option value="admin" @selected($role === 'admin')>Admin</option>
                                    </select>
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status Akun
                                    <select class="field-control" name="status" required>
                                        <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                                        <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                                    </select>
                                </label>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Program Studi / Unit Kerja
                                    <input class="field-control" type="text" name="prodi"
                                        value="{{ $prodi === '-' ? '' : $prodi }}"
                                        placeholder="Sistem Informasi / BAAK">
                                </label>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-light" data-close-modal>Batal</button>
                            <button type="submit" class="btn btn-primary">
                                {!! $renderIcon('check') !!}
                                Simpan Pengguna
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        {{-- Hapus Pengguna --}}
        <div class="modal-layer" id="delete-user-{{ $uid }}" hidden>
            <div class="modal-backdrop" data-close-modal></div>
            <section class="modal-panel" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <div class="eyebrow">KONFIRMASI PENGHAPUSAN</div>
                        <h2>Hapus Pengguna</h2>
                    </div>
                    <button type="button" class="icon-button" data-close-modal aria-label="Tutup">
                        {!! $renderIcon('x') !!}
                    </button>
                </div>
                <div class="modal-body">
                    <div class="hint-box">{{ $nim }} · {{ $nama }} · {{ ucfirst($role) }} ·
                        {{ ucfirst($status) }}</div>
                    <p class="mt-20">Apakah Anda yakin ingin menghapus data pengguna ini secara permanen?</p>
                    <form method="POST" action="{{ url('/Mahasiswa/' . $uid) }}">
                        @csrf
                        @method('DELETE')
                        <div class="form-actions">
                            <button type="button" class="btn btn-light" data-close-modal>Batal</button>
                            <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    @endforeach

    <div id="toastStack" class="toast-stack" aria-live="polite"></div>
    @if (session('success') || $errors->any())
        <div id="flashToastData" data-success="{{ session('success') }}" data-error="{{ $errors->first() }}"
            data-reopen-modal="{{ $errors->any() ? 'modalTambahUser' : '' }}" hidden></div>
    @endif
    <script src="{{ asset('js/mahasiswa.js') }}" defer></script>
    <script src="{{ asset('js/sidebar-icons.js') }}" defer></script>
</body>

</html>
