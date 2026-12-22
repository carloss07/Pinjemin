<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PengembalianController extends Controller
{
    private const LABELS = [
        'pending'  => 'Tertunda',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'borrowed' => 'Dipinjam',
        'overdue'  => 'Terlambat',
        'returned' => 'Dikembalikan',
        'canceled' => 'Dibatalkan',
    ];

    /*
    |--------------------------------------------------------------------------
    | Mengambil Data dari Database
    |--------------------------------------------------------------------------
    */

    private function data(): array
    {
        $users = DB::table('mahasiswa')
            ->get()
            ->map(function ($row) {
                return [
                    'id'       => $row->id,
                    'nim'      => $row->nim,
                    'nama'     => $row->nama,
                    'prodi'    => $row->prodi ?? '',
                    'angkatan' => $row->angkatan ?? '',
                ];
            })
            ->all();

        $assets = DB::table('item')
            ->get()
            ->map(function ($row) {
                return [
                    'id'               => $row->id,
                    'IC'               => $row->IC,
                    'nama'             => $row->nama,
                    'jumlah'           => (int) ($row->jumlah ?? 0),
                    'type'             => $row->type ?? 'barang',
                    'category_id'      => $row->category_id ?? null,
                    'location'         => $row->location ?? '',
                    'stock_total'      => (int) ($row->stock_total ?? $row->jumlah ?? 0),
                    'stock_available'  => (int) ($row->stock_available ?? $row->jumlah ?? 0),
                    'condition_status' => $row->condition_status ?? 'baik',
                    'photo_path'       => $row->photo_path ?? '',
                ];
            })
            ->all();

        $date = fn ($value) => $value
            ? Carbon::parse($value, 'Asia/Jakarta')->format('Y-m-d\TH:i')
            : '';

        $requests = DB::table('peminjaman')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($p) use ($date) {
                $r = [
                    'id'              => $p->id,
                    'kode_peminjaman' => $p->kode_peminjaman,
                    'userId'          => $p->nim,
                    'assetId'         => $p->IC,
                    'start'           => $date($p->mulai_pinjam),
                    'due'             => $date($p->batas_kembali),
                    'qty'             => (int) $p->jumlah,
                    'status'          => $p->status,
                    'notes'           => $p->keperluan ?? '',
                    'rejectionReason' => '',
                    'identityPhoto'   => $p->foto_identitas ?? '',
                    'assetPhoto'      => $p->foto_barang ?? '',
                    'handoverPhoto'   => $p->foto_penyerahan ?? '',
                    'createdAt'       => $date($p->created_at),
                ];

                if (
                    $p->status === 'returned'
                    || !empty($p->waktu_pengembalian)
                    || !empty($p->kondisi_barang)
                ) {
                    $r['returnInfo'] = [
                        'date'      => $date($p->waktu_pengembalian),
                        'condition' => $p->kondisi_barang ?? 'baik',
                        'fine'      => (int) ($p->denda ?? 0),
                        'notes'     => $p->catatan_pengembalian ?? '',
                        'photo'     => $p->foto_pengembalian ?? '',
                    ];
                }

                return $r;
            })
            ->all();

        return compact('users', 'assets', 'requests');
    }

    /*
    |--------------------------------------------------------------------------
    | Menentukan Status Tampilan Transaksi
    |--------------------------------------------------------------------------
    */

    private function status(array $row): string
    {
        if ($row['status'] === 'borrowed' && !empty($row['due'])) {
            return Carbon::parse($row['due'], 'Asia/Jakarta')->isPast()
                ? 'overdue'
                : 'borrowed';
        }

        return $row['status'];
    }

    /*
    |--------------------------------------------------------------------------
    | Menampilkan Halaman Pengembalian
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $data = $this->data();

        $users  = collect($data['users'])->keyBy('id');
        $assets = collect($data['assets'])->keyBy('id');

        $all = collect($data['requests'])
            ->map(function ($r) use ($users, $assets) {
                $r['user']          = $users->get($r['userId']);
                $r['asset']         = $assets->get($r['assetId']);
                $r['displayStatus'] = $this->status($r);

                return $r;
            })
            ->sortByDesc('createdAt')
            ->values();

        $summary = [];
        foreach (['pending', 'approved', 'rejected', 'borrowed'] as $st) {
            $summary[$st] = $all->where('status', $st)->count();
        }
        $summary['overdue']  = $all->where('displayStatus', 'overdue')->count();
        $summary['returned'] = $all->where('status', 'returned')->count();

        $filters = $request->validate([
            'search' => 'nullable|string|max:150',
            'status' => 'nullable|in:' . implode(',', array_keys(self::LABELS)),
        ]);

        $search = $filters['search'] ?? '';
        $status = $filters['status'] ?? '';

        $rows = $all->filter(function ($r) use ($search, $status) {
            $haystack = implode(' ', [
                $r['kode_peminjaman'] ?? '',
                $r['id'],
                $r['user']['nama'] ?? '',
                $r['user']['nim'] ?? '',
                $r['asset']['nama'] ?? '',
                $r['asset']['IC'] ?? '',
            ]);

            return ($search === '' || mb_stripos($haystack, $search) !== false)
                && ($status === '' || $r['displayStatus'] === $status);
        });

        $labels   = self::LABELS;
        $borrowed = $all->where('status', 'borrowed');

        return view('Pengembalian', compact(
    'rows',
    'all',
    'summary',
    'labels',
    'borrowed',
    'assets',
    'search',
    'status'
));
    }

    /*
    |--------------------------------------------------------------------------
    | Memproses Perubahan Transaksi
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $input = $request->validate([
            'requestId' => 'required',
            'operation' => 'required|in:return,edit,edit_return,approve,reject,handover,delete',
        ]);

        $data = $this->data();

        $key = array_search(
            (string) $input['requestId'],
            array_map('strval', array_column($data['requests'], 'id')),
            true
        );

        abort_if($key === false, 404);

        $r      = $data['requests'][$key];
        $assets = collect($data['assets'])->keyBy('id');
        $asset  = $assets->get($r['assetId']);

        $operation = $input['operation'];

        $allowed = [
            'return'      => ['borrowed'],
            'edit'        => ['pending', 'borrowed'],
            'edit_return' => ['returned'],
            'approve'     => ['pending'],
            'reject'      => ['pending'],
            'handover'    => ['approved'],
            'delete'      => ['returned'],
        ];

        if (!in_array($r['status'], $allowed[$operation], true)) {
            $this->fail('Status transaksi tidak sesuai.');
        }

        if (
            in_array($operation, ['return', 'edit_return', 'approve', 'handover', 'edit'], true)
            && !$asset
        ) {
            $this->fail('Data aset tidak ditemukan.');
        }

        $assetKind = $asset['type'] ?? 'barang';

        switch ($operation) {
            case 'return':
                $v = $request->validate([
                    'date'        => 'required|date_format:Y-m-d\TH:i',
                    'condition'   => 'required|in:baik,rusak ringan,rusak berat',
                    'fine'        => 'required|integer|min:0|max:1000000000',
                    'notes'       => 'nullable|string|max:500',
                    'returnPhoto' => ($assetKind === 'barang' ? 'required' : 'nullable')
                        . '|image|mimes:jpg,jpeg,png,webp|max:8192',
                ]);

                $date = Carbon::parse($v['date'], 'Asia/Jakarta');

                if (
                    $date->lt(Carbon::parse($r['start'], 'Asia/Jakarta'))
                    || $date->gt(Carbon::now('Asia/Jakarta')->addMinute())
                ) {
                    $this->fail('Waktu pengembalian tidak valid.');
                }

                if (
                    ($v['fine'] > 0 || $v['condition'] !== 'baik')
                    && empty(trim($v['notes'] ?? ''))
                ) {
                    $this->fail('Catatan denda atau kerusakan wajib diisi.');
                }

                $r['returnInfo'] = [
                    'date'      => $v['date'],
                    'condition' => $v['condition'],
                    'fine'      => (int) $v['fine'],
                    'notes'     => $v['notes'] ?? '',
                    'photo'     => $this->photo($request, 'returnPhoto', 'pengembalian'),
                ];
                $r['status'] = 'returned';
                break;

            case 'edit_return':
                if (!isset($r['returnInfo'])) {
                    $this->fail('Data pengembalian tidak ditemukan.');
                }

                $v = $request->validate([
                    'date'        => 'required|date_format:Y-m-d\TH:i',
                    'condition'   => 'required|in:baik,rusak ringan,rusak berat',
                    'fine'        => 'required|integer|min:0|max:1000000000',
                    'notes'       => 'nullable|string|max:500',
                    'returnPhoto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
                ]);

                $date = Carbon::parse($v['date'], 'Asia/Jakarta');

                if (
                    $date->lt(Carbon::parse($r['start'], 'Asia/Jakarta'))
                    || $date->gt(Carbon::now('Asia/Jakarta')->addMinute())
                ) {
                    $this->fail('Waktu pengembalian tidak valid.');
                }

                if (
                    ($v['fine'] > 0 || $v['condition'] !== 'baik')
                    && empty(trim($v['notes'] ?? ''))
                ) {
                    $this->fail('Catatan denda atau kerusakan wajib diisi.');
                }

                $oldPhoto = $r['returnInfo']['photo'] ?? '';

                if (
                    $assetKind === 'barang'
                    && empty($oldPhoto)
                    && !$request->hasFile('returnPhoto')
                ) {
                    $this->fail('Foto bukti pengembalian wajib diisi.');
                }

                $r['returnInfo'] = [
                    'date'      => $v['date'],
                    'condition' => $v['condition'],
                    'fine'      => (int) $v['fine'],
                    'notes'     => $v['notes'] ?? '',
                    'photo'     => $request->hasFile('returnPhoto')
                        ? $this->photo($request, 'returnPhoto', 'pengembalian')
                        : $oldPhoto,
                ];
                break;

            case 'reject':
                $v = $request->validate([
                    'reason' => 'required|string|min:8|max:500',
                ]);
                $r['rejectionReason'] = $v['reason'];
                $r['status']          = 'rejected';
                break;

            case 'approve':
                $this->availability($data, $r, $asset);
                $r['status'] = 'approved';
                break;

            case 'handover':
                $this->availability($data, $r, $asset);

                $request->validate([
                    'handoverPhoto' => ($assetKind === 'barang' ? 'required' : 'nullable')
                        . '|image|mimes:jpg,jpeg,png,webp|max:8192',
                ]);

                $r['handoverPhoto'] = $this->photo($request, 'handoverPhoto', 'penyerahan');
                $r['status']        = 'borrowed';
                break;

            case 'edit':
                $locked = $r['status'] === 'borrowed';

                $v = $request->validate([
                    'due'        => 'required|date_format:Y-m-d\TH:i',
                    'notes'      => 'nullable|string|max:400',
                    'assetId'    => 'required',
                    'start'      => 'nullable|date_format:Y-m-d\TH:i',
                    'qty'        => 'nullable|integer|min:1',
                    'assetPhoto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
                ]);

                $oldAsset = $r['assetId'];

                if (!$locked) {
                    if (
                        !$assets->has((int) $v['assetId'])
                        || empty($v['start'])
                        || empty($v['qty'])
                    ) {
                        $this->fail('Aset, tanggal mulai dan jumlah wajib diisi.');
                    }

                    $r['assetId'] = (int) $v['assetId'];
                    $r['start']   = $v['start'];
                    $r['qty']     = (int) $v['qty'];
                }

                if (
                    $locked
                    && $v['due'] !== $r['due']
                    && Carbon::parse($v['due'], 'Asia/Jakarta')->isPast()
                ) {
                    $this->fail('Batas pengembalian baru harus di masa depan.');
                }

                $r['due']   = $v['due'];
                $r['notes'] = $v['notes'] ?? '';

                $asset = $assets->get($r['assetId']);
                if (!$asset) {
                    $this->fail('Data aset tidak ditemukan.');
                }

                $this->availability($data, $r, $asset);

                $newAssetKind = $asset['type'] ?? 'barang';

                if (!$locked) {
                    if (
                        $newAssetKind === 'barang'
                        && !$request->hasFile('assetPhoto')
                        && (
                            (string) $oldAsset !== (string) $r['assetId']
                            || empty($r['assetPhoto'])
                        )
                    ) {
                        $this->fail('Foto barang yang dipinjam wajib dilampirkan.');
                    }

                    $r['assetPhoto'] = $newAssetKind === 'barang'
                        ? ($this->photo($request, 'assetPhoto', 'barang') ?: ($r['assetPhoto'] ?? ''))
                        : '';
                }
                break;

            case 'delete':
                break;
        }

        DB::transaction(function () use ($operation, $r, $allowed) {
            $current = DB::table('peminjaman')
                ->where('id', $r['id'])
                ->lockForUpdate()
                ->first();

            abort_if(!$current, 404);

            if (!in_array($current->status, $allowed[$operation], true)) {
                $this->fail('Status transaksi sudah berubah.');
            }

            switch ($operation) {
                case 'return':
                case 'edit_return':
                    DB::table('peminjaman')
                        ->where('id', $r['id'])
                        ->update([
                            'status'               => 'returned',
                            'waktu_pengembalian'   => Carbon::parse($r['returnInfo']['date'], 'Asia/Jakarta')
                                ->format('Y-m-d H:i:s'),
                            'kondisi_barang'       => $r['returnInfo']['condition'],
                            'denda'                => $r['returnInfo']['fine'],
                            'catatan_pengembalian' => $r['returnInfo']['notes'],
                            'foto_pengembalian'    => $r['returnInfo']['photo'],
                            'updated_at'           => now(),
                        ]);
                    break;

                case 'approve':
                    DB::table('peminjaman')
                        ->where('id', $r['id'])
                        ->update([
                            'status'     => 'approved',
                            'updated_at' => now(),
                        ]);
                    break;

                case 'reject':
                    DB::table('peminjaman')
                        ->where('id', $r['id'])
                        ->update([
                            'status'     => 'rejected',
                            'updated_at' => now(),
                        ]);
                    break;

                case 'handover':
                    DB::table('peminjaman')
                        ->where('id', $r['id'])
                        ->update([
                            'status'          => 'borrowed',
                            'foto_penyerahan' => $r['handoverPhoto'],
                            'updated_at'      => now(),
                        ]);
                    break;

                case 'edit':
                    DB::table('peminjaman')
                        ->where('id', $r['id'])
                        ->update([
                            'IC'            => $r['assetId'],
                            'mulai_pinjam'  => Carbon::parse($r['start'], 'Asia/Jakarta')
                                ->format('Y-m-d H:i:s'),
                            'batas_kembali' => Carbon::parse($r['due'], 'Asia/Jakarta')
                                ->format('Y-m-d H:i:s'),
                            'jumlah'        => $r['qty'],
                            'keperluan'     => $r['notes'],
                            'foto_barang'   => $r['assetPhoto'],
                            'updated_at'    => now(),
                        ]);
                    break;

                case 'delete':
                    DB::table('peminjaman')
                        ->where('id', $r['id'])
                        ->delete();
                    break;
            }
        });

        $message = match ($operation) {
            'return'      => 'Pengembalian berhasil dicatat.',
            'edit_return' => 'Data pengembalian berhasil diperbarui.',
            'delete'      => 'Transaksi pengembalian berhasil dihapus.',
            'approve'     => 'Peminjaman berhasil disetujui.',
            'reject'      => 'Peminjaman berhasil ditolak.',
            'handover'    => 'Serah terima barang berhasil dicatat.',
            'edit'        => 'Data peminjaman berhasil diperbarui.',
            default       => 'Perubahan transaksi berhasil disimpan.',
        };

        return redirect()
            ->route('admin.pengembalian')
            ->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi Ketersediaan Aset
    |--------------------------------------------------------------------------
    */

    private function availability(
        array $data,
        array $r,
        array $asset
    ): void {
        $start = Carbon::parse($r['start'], 'Asia/Jakarta');
        $due   = Carbon::parse($r['due'], 'Asia/Jakarta');

        $stock     = (int) ($asset['stock_total'] ?? $asset['jumlah'] ?? 0);
        $condition = $asset['condition_status'] ?? 'baik';
        $kind      = $asset['type'] ?? 'barang';

        if (
            $due->lte($start)
            || $condition !== 'baik'
            || $r['qty'] < 1
            || $r['qty'] > $stock
            || ($kind === 'ruangan' && $r['qty'] !== 1)
        ) {
            $this->fail('Periode, kondisi aset atau jumlah tidak valid.');
        }

        $occupied = 0;

        foreach ($data['requests'] as $other) {
            if (
                (string) $other['id'] === (string) $r['id']
                || (string) $other['assetId'] !== (string) $r['assetId']
                || !in_array($other['status'], ['approved', 'borrowed'], true)
            ) {
                continue;
            }

            $end = Carbon::parse($other['due'], 'Asia/Jakarta');

            if ($other['status'] === 'borrowed') {
                $end = $end->max(Carbon::now('Asia/Jakarta')->addYear());
            }

            if (
                Carbon::parse($other['start'], 'Asia/Jakarta')->lt($due)
                && $end->gt($start)
            ) {
                $occupied += $other['qty'];
            }
        }

        if ($occupied + $r['qty'] > $stock) {
            $this->fail('Stok tidak mencukupi atau jadwal berbenturan.');
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'transaction' => $message,
        ]);
    }

    private function photo(Request $request, string $field, string $folder): string
    {
        return $request->hasFile($field)
            ? $request->file($field)->store($folder, 'public')
            : '';
    }

    public function photoPreview(
        Request $request,
        string $id,
        string $kind
    ) {
        $row = collect($this->data()['requests'])->first(function ($item) use ($id) {
            return (string) $item['id'] === $id
                || (string) ($item['kode_peminjaman'] ?? '') === $id;
        });

        abort_unless($row, 404);

        $path = match ($kind) {
            'return'   => $row['returnInfo']['photo'] ?? '',
            'handover' => $row['handoverPhoto'] ?? '',
            'asset'    => $row['assetPhoto'] ?? '',
            'identity' => $row['identityPhoto'] ?? '',
            default    => '',
        };

        abort_unless(
            is_string($path)
            && $path !== ''
            && Storage::disk('public')->exists($path),
            404
        );

        return Storage::disk('public')->response($path);
    }
}