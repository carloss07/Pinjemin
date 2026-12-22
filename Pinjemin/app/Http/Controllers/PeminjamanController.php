<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Mahasiswa;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class PeminjamanController extends Controller
{
    // READ: Ambil daftar peminjaman + data dropdown modal
    public function index()
    {
        // Otomatis ubah status 'borrowed' menjadi 'overdue' jika sudah melewati batas_kembali
        Peminjaman::where('status', 'borrowed')
            ->where('batas_kembali', '<', now())
            ->update(['status' => 'overdue']);

        $peminjamanList = Peminjaman::with(['mahasiswa', 'item'])->latest()->get();
        $mahasiswaList = Mahasiswa::all();
        $itemList = Item::all();

        // Hitung Mini KPI di bagian atas halaman
        $menungguCount = Peminjaman::where('status', 'pending')->count();
        $disetujuiCount = Peminjaman::where('status', 'approved')->count();
        $dipinjamCount = Peminjaman::whereIn('status', ['borrowed', 'overdue'])->count();

        return view('pengajuan', compact(
            'peminjamanList',
            'mahasiswaList',
            'itemList',
            'menungguCount',
            'disetujuiCount',
            'dipinjamCount'
        ));
    }

    // CREATE: Simpan pengajuan baru dari modal "Buat Pengajuan"
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'            => 'required|exists:mahasiswa,id',
            'IC'             => 'required|exists:item,id',
            'mulai_pinjam'   => 'required|date',
            'batas_kembali'  => 'required|date|after:mulai_pinjam',
            'jumlah'         => 'required|integer|min:1',
            'keperluan'      => 'nullable|string|max:400',
            'foto_identitas' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'foto_barang'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        // Cek ketersediaan stok pada irisan waktu yang dipilih
        $sisaTersedia = $this->hitungSisaStok(
            $validated['IC'],
            $validated['mulai_pinjam'],
            $validated['batas_kembali']
        );

        if ($validated['jumlah'] > $sisaTersedia) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'jumlah' => "Stok tidak mencukupi pada jadwal tersebut. Tersisa {$sisaTersedia} unit tersedia."
                ]);
        }

        // Generate kode transaksi otomatis berdasarkan kode terbesar yang aktif
        $lastKode = Peminjaman::max('kode_peminjaman');
        $nextNumber = $lastKode ? ((int) str_replace('PJM-', '', $lastKode)) + 1 : 1001;

        $validated['kode_peminjaman'] = 'PJM-' . $nextNumber;
        $validated['status'] = 'pending';

        if ($request->hasFile('foto_identitas')) {
            $validated['foto_identitas'] = $request->file('foto_identitas')->store('identitas', 'public');
        }

        if ($request->hasFile('foto_barang')) {
            $validated['foto_barang'] = $request->file('foto_barang')->store('barang', 'public');
        }

        Peminjaman::create($validated);

        return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil dibuat.');
    }

    // Helper: Hitung sisa stok item pada rentang waktu tertentu
    private function hitungSisaStok($itemId, $mulai, $batas, $excludePeminjamanId = null)
    {
        $item = Item::findOrFail($itemId);

        $terpakai = Peminjaman::where('IC', $itemId)
            ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
            ->when($excludePeminjamanId, function ($q) use ($excludePeminjamanId) {
                $q->where('id', '!=', $excludePeminjamanId);
            })
            ->where('mulai_pinjam', '<', $batas)
            ->where('batas_kembali', '>', $mulai)
            ->sum('jumlah');

        return max(0, $item->jumlah - $terpakai);
    }

    // UPDATE: Edit data pengajuan
    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'nim'            => 'required|exists:mahasiswa,id',
            'IC'             => 'required|exists:item,id',
            'mulai_pinjam'   => 'required|date',
            'batas_kembali'  => 'required|date|after:mulai_pinjam',
            'jumlah'         => 'required|integer|min:1',
            'keperluan'      => 'nullable|string|max:400',
            'foto_identitas' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'foto_barang'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        // Cek ketersediaan stok (kecualikan transaksi yang sedang diedit ini)
        $sisaTersedia = $this->hitungSisaStok(
            $validated['IC'],
            $validated['mulai_pinjam'],
            $validated['batas_kembali'],
            $peminjaman->id
        );

        if ($validated['jumlah'] > $sisaTersedia) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'jumlah' => "Stok tidak mencukupi pada jadwal tersebut. Tersisa {$sisaTersedia} unit tersedia."
                ]);
        }

        if ($request->hasFile('foto_identitas')) {
            if ($peminjaman->foto_identitas) {
                Storage::disk('public')->delete($peminjaman->foto_identitas);
            }
            $validated['foto_identitas'] = $request->file('foto_identitas')->store('identitas', 'public');
        }

        if ($request->hasFile('foto_barang')) {
            if ($peminjaman->foto_barang) {
                Storage::disk('public')->delete($peminjaman->foto_barang);
            }
            $validated['foto_barang'] = $request->file('foto_barang')->store('barang', 'public');
        }

        $peminjaman->update($validated);

        return redirect()->back()->with('success', 'Pengajuan berhasil diperbarui.');
    }

    // UPDATE STATUS: Untuk tombol Setujui, Tolak, Serah Terima, & Pengembalian
    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'status'               => 'required|in:pending,approved,borrowed,overdue,returned,rejected,canceled',
            'foto_penyerahan'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
            'waktu_pengembalian'   => 'nullable|date',
            'kondisi_barang'       => 'nullable|in:baik,rusak ringan,rusak berat',
            'denda'                => 'nullable|integer|min:0',
            'catatan_pengembalian' => 'nullable|string|max:500',
            'foto_pengembalian'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        if (!empty($validated['waktu_pengembalian']) && !empty($peminjaman->mulai_pinjam)) {
            $waktuKembali = Carbon::parse($validated['waktu_pengembalian'], 'Asia/Jakarta');
            $waktuPinjam = Carbon::parse($peminjaman->mulai_pinjam, 'Asia/Jakarta');

            if ($waktuKembali->lt($waktuPinjam)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'waktu_pengembalian' => 'Waktu pengembalian tidak boleh sebelum tanggal peminjaman.',
                    ]);
            }
        }

        if ($request->hasFile('foto_penyerahan')) {
            if ($peminjaman->foto_penyerahan) {
                Storage::disk('public')->delete($peminjaman->foto_penyerahan);
            }
            $validated['foto_penyerahan'] = $request->file('foto_penyerahan')->store('penyerahan', 'public');
        }

        if ($request->hasFile('foto_pengembalian')) {
            if ($peminjaman->foto_pengembalian) {
                Storage::disk('public')->delete($peminjaman->foto_pengembalian);
            }
            $validated['foto_pengembalian'] = $request->file('foto_pengembalian')->store('pengembalian', 'public');
        }

        $peminjaman->update($validated);

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    // DELETE: Hapus draf pengajuan
    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->foto_identitas) {
            Storage::disk('public')->delete($peminjaman->foto_identitas);
        }

        if ($peminjaman->foto_barang) {
            Storage::disk('public')->delete($peminjaman->foto_barang);
        }

        if ($peminjaman->foto_penyerahan) {
            Storage::disk('public')->delete($peminjaman->foto_penyerahan);
        }

        if ($peminjaman->foto_pengembalian) {
            Storage::disk('public')->delete($peminjaman->foto_pengembalian);
        }

        $peminjaman->delete();

        return redirect()->back()->with('success', 'Pengajuan berhasil dihapus.');
    }
}