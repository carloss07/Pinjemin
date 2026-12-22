<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'kode_peminjaman' => 'PJM-1001',
                'nim' => 1,
                'IC' => 1, // Ruang Seminar B-301
                'mulai_pinjam' => '2026-11-25 18:09:00',
                'batas_kembali' => '2026-11-26 21:09:00',
                'waktu_pengembalian' => null,
                'jumlah' => 1,
                'keperluan' => 'Workshop pengenalan UI/UX dan desain produk mahasiswa',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => null,
                'denda' => 0,
                'catatan_pengembalian' => null,
                'foto_pengembalian' => null,
                'status' => 'approved',
                'created_at' => '2026-11-25 11:09:40',
                'updated_at' => '2026-11-25 11:10:18',
            ],
            [
                'id' => 2,
                'kode_peminjaman' => 'PJM-1002',
                'nim' => 1,
                'IC' => 1, // Ruang Seminar B-301
                'mulai_pinjam' => '2026-11-28 18:10:00',
                'batas_kembali' => '2026-11-29 21:10:00',
                'waktu_pengembalian' => null,
                'jumlah' => 1,
                'keperluan' => 'Rapat persiapan kegiatan organisasi kemahasiswaan',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => null,
                'denda' => 0,
                'catatan_pengembalian' => null,
                'foto_pengembalian' => null,
                'status' => 'rejected',
                'created_at' => '2026-11-25 11:10:59',
                'updated_at' => '2026-11-25 11:11:03',
            ],
            [
                'id' => 3,
                'kode_peminjaman' => 'PJM-1003',
                'nim' => 5,
                'IC' => 2, // Ruang Seminar B-302
                'mulai_pinjam' => '2026-11-25 18:11:00',
                'batas_kembali' => '2026-11-25 21:11:00',
                'waktu_pengembalian' => null,
                'jumlah' => 1,
                'keperluan' => 'Diskusi kelompok dan persiapan presentasi mata kuliah',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => null,
                'denda' => 0,
                'catatan_pengembalian' => null,
                'foto_pengembalian' => null,
                'status' => 'pending',
                'created_at' => '2026-11-25 11:11:23',
                'updated_at' => '2026-11-25 11:11:23',
            ],
            [
                'id' => 4,
                'kode_peminjaman' => 'PJM-1004',
                'nim' => 3,
                'IC' => 15, // Microphone Wireless Shure
                'mulai_pinjam' => '2026-11-25 18:11:00',
                'batas_kembali' => '2026-11-25 21:11:00',
                'waktu_pengembalian' => null,
                'jumlah' => 20,
                'keperluan' => 'Perlengkapan audio untuk acara seminar nasional kampus',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => null,
                'denda' => 0,
                'catatan_pengembalian' => null,
                'foto_pengembalian' => null,
                'status' => 'borrowed',
                'created_at' => '2026-11-25 11:11:49',
                'updated_at' => '2026-11-25 11:12:26',
            ],
            [
                'id' => 5,
                'kode_peminjaman' => 'PJM-1005',
                'nim' => 6,
                'IC' => 9, // Folding Chair
                'mulai_pinjam' => '2026-11-27 18:12:00',
                'batas_kembali' => '2026-11-30 21:12:00',
                'waktu_pengembalian' => '2026-12-01 18:13:00',
                'jumlah' => 20,
                'keperluan' => 'Tambahan kursi peserta untuk kegiatan pameran dan bazar kampus di area lobby utama gedung.',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => 'rusak berat',
                'denda' => 2000000,
                'catatan_pengembalian' => 'Beberapa unit kursi mengalami kerusakan parah pada rangka dan engsel.',
                'foto_pengembalian' => null,
                'status' => 'returned',
                'created_at' => '2026-11-25 11:12:59',
                'updated_at' => '2026-11-25 11:13:52',
            ],
            [
                'id' => 6,
                'kode_peminjaman' => 'PJM-1006',
                'nim' => 4,
                'IC' => 10, // Bola Lampu Visalux
                'mulai_pinjam' => '2026-11-16 18:13:00',
                'batas_kembali' => '2026-11-23 21:13:00',
                'waktu_pengembalian' => null,
                'jumlah' => 13,
                'keperluan' => 'Pencahayaan tambahan untuk dekorasi panggung acara malam keakraban',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => null,
                'denda' => 0,
                'catatan_pengembalian' => null,
                'foto_pengembalian' => null,
                'status' => 'overdue',
                'created_at' => '2026-11-25 11:14:45',
                'updated_at' => '2026-11-25 11:14:56',
            ],
            [
                'id' => 7,
                'kode_peminjaman' => 'PJM-1007',
                'nim' => 2,
                'IC' => 11, // Proyektor Acer
                'mulai_pinjam' => '2026-12-02 09:00:00',
                'batas_kembali' => '2026-12-02 15:00:00',
                'waktu_pengembalian' => '2026-12-02 14:45:00',
                'jumlah' => 2,
                'keperluan' => 'Presentasi seminar kelas',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => 'baik',
                'denda' => 0,
                'catatan_pengembalian' => 'Dikembalikan lengkap dan berfungsi normal',
                'foto_pengembalian' => null,
                'status' => 'returned',
                'created_at' => '2026-12-02 08:30:00',
                'updated_at' => '2026-12-02 14:45:00',
            ],
            [
                'id' => 8,
                'kode_peminjaman' => 'PJM-1008',
                'nim' => 5,
                'IC' => 14, // Laptop Asus Vivobook
                'mulai_pinjam' => '2026-12-05 10:00:00',
                'batas_kembali' => '2026-12-07 17:00:00',
                'waktu_pengembalian' => null,
                'jumlah' => 3,
                'keperluan' => 'Praktikum pengembangan aplikasi web',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => null,
                'denda' => 0,
                'catatan_pengembalian' => null,
                'foto_pengembalian' => null,
                'status' => 'borrowed',
                'created_at' => '2026-12-05 08:15:00',
                'updated_at' => '2026-12-05 10:05:00',
            ],
            [
                'id' => 9,
                'kode_peminjaman' => 'PJM-1009',
                'nim' => 3,
                'IC' => 3, // Ruang Seminar A-201
                'mulai_pinjam' => '2026-12-10 13:00:00',
                'batas_kembali' => '2026-12-10 17:00:00',
                'waktu_pengembalian' => null,
                'jumlah' => 1,
                'keperluan' => 'Rapat koordinasi proyek kelompok',
                'foto_identitas' => null,
                'foto_barang' => null,
                'foto_penyerahan' => null,
                'kondisi_barang' => null,
                'denda' => 0,
                'catatan_pengembalian' => null,
                'foto_pengembalian' => null,
                'status' => 'pending',
                'created_at' => '2026-12-09 16:20:00',
                'updated_at' => '2026-12-09 16:20:00',
            ],
        ];

        foreach ($rows as $row) {
            Peminjaman::updateOrCreate(
                ['id' => $row['id']],
                $row
            );
        }

        // Samakan auto-increment agar input data baru berikutnya mulai dari ID terakhir + 1
        $nextId = count($rows) + 1;
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE peminjaman AUTO_INCREMENT = {$nextId}");
        }
    }
}