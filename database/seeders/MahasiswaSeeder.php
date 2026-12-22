<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $rows = [
            // Data awal
            ['nim' => '2201001', 'nama' => 'Ayu Lestari',        'telepon' => '081234560001', 'email' => 'ayu.lestari@mahasiswa.ac.id',  'prodi' => 'Teknik Informatika', 'role' => 'admin',     'status' => 'aktif'],
            ['nim' => '2201002', 'nama' => 'Budi Santoso',       'telepon' => '081234560002', 'email' => 'budi.santoso@mahasiswa.ac.id', 'prodi' => 'Teknik Informatika', 'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2331001', 'nama' => 'Citra Maharani',     'telepon' => '081234560003', 'email' => 'citra.m@mahasiswa.ac.id',      'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2441001', 'nama' => 'Dimas Pratama',      'telepon' => '081234560004', 'email' => 'dimas.p@mahasiswa.ac.id',      'prodi' => 'Teknik Elektro',     'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2531037', 'nama' => 'Felix Reagan',       'telepon' => '081234560005', 'email' => 'felix.r@mahasiswa.ac.id',      'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2231043', 'nama' => 'Vicky Emeleo Putra', 'telepon' => '081234560006', 'email' => 'vicky.ep@mahasiswa.ac.id',     'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2411112', 'nama' => 'Bima Sakti',         'telepon' => '081234560007', 'email' => 'bima.sakti@mahasiswa.ac.id',   'prodi' => 'Akuntansi',          'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2541043', 'nama' => 'Romeo Juliet',       'telepon' => '081234560008', 'email' => 'romeo.j@mahasiswa.ac.id',      'prodi' => 'Teknik Elektro',     'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2551092', 'nama' => 'Jennifer Clain',     'telepon' => '081234560009', 'email' => 'jennifer.c@mahasiswa.ac.id',   'prodi' => 'Biologi',            'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2531012', 'nama' => 'Boron Cross',        'telepon' => '081234560010', 'email' => 'boron.c@mahasiswa.ac.id',      'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2241043', 'nama' => 'James Baker',        'telepon' => '081234560011', 'email' => 'james.b@mahasiswa.ac.id',      'prodi' => 'Teknik Elektro',     'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2341042', 'nama' => 'Siti Mayudah',       'telepon' => '081234560012', 'email' => 'siti.m@mahasiswa.ac.id',       'prodi' => 'Teknik Elektro',     'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2531221', 'nama' => 'William Jono',       'telepon' => '081234560013', 'email' => 'william.j@mahasiswa.ac.id',    'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2531122', 'nama' => 'Mutiyah Layadi',     'telepon' => '081234560014', 'email' => 'mutiyah.l@mahasiswa.ac.id',    'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],

            // Data tambahan khusus MahasiswaSeeder
            ['nim' => '2531031', 'nama' => 'Willyanto Tan',      'telepon' => '081234560015', 'email' => 'willyanto.t@mahasiswa.ac.id',  'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2531134', 'nama' => 'Carly Wijaya',       'telepon' => '081234560016', 'email' => 'carly.w@mahasiswa.ac.id',      'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2531043', 'nama' => 'Janssen Halim',      'telepon' => '081234560017', 'email' => 'janssen.h@mahasiswa.ac.id',    'prodi' => 'Sistem Informasi',   'role' => 'mahasiswa', 'status' => 'aktif'],
            ['nim' => '2421008', 'nama' => 'Nadia Kusuma',       'telepon' => '081234560018', 'email' => 'nadia.k@mahasiswa.ac.id',      'prodi' => 'Manajemen',          'role' => 'mahasiswa', 'status' => 'nonaktif'],
        ];

        foreach ($rows as $row) {
            DB::table('mahasiswa')->updateOrInsert(
                ['nim' => $row['nim']],
                $row + [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}