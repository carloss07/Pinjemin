<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            // Data awal
            ['nama_laporan' => 'Laporan M1 11 2026', 'tanggal_awal' => '2026-11-01', 'tanggal_akhir' => '2026-11-07'],
            ['nama_laporan' => 'Laporan M2 11 2026', 'tanggal_awal' => '2026-11-08', 'tanggal_akhir' => '2026-11-14'],

            // Data tambahan khusus LaporanSeeder
            ['nama_laporan' => 'Laporan M3 11 2026', 'tanggal_awal' => '2026-11-15', 'tanggal_akhir' => '2026-11-21'],
            ['nama_laporan' => 'Laporan M4 11 2026', 'tanggal_awal' => '2026-11-22', 'tanggal_akhir' => '2026-11-30'],
            ['nama_laporan' => 'Laporan M1 12 2026', 'tanggal_awal' => '2026-12-01', 'tanggal_akhir' => '2026-12-07'],
        ];

        foreach ($rows as $row) {
            DB::table('laporan')->updateOrInsert(
                ['nama_laporan' => $row['nama_laporan']],
                $row + [
                    'created_at' => $now,
                ]
            );
        }
    }
}