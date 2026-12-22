<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $catRuangan      = Category::firstOrCreate(['name' => 'Ruangan'])->id;
        $catElektronik   = Category::firstOrCreate(['name' => 'Elektronik'])->id;
        $catMultimedia   = Category::firstOrCreate(['name' => 'Multimedia'])->id;
        $catAudio        = Category::firstOrCreate(['name' => 'Audio'])->id;
        $catPerlengkapan = Category::firstOrCreate(['name' => 'Perlengkapan'])->id;

        $rows = [
            // Data awal (id 1 s.d. 22)
            ['id' => 1,  'IC' => 'AST-001', 'nama' => 'Ruang Seminar B-301',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung B Lantai 3'],
            ['id' => 2,  'IC' => 'AST-002', 'nama' => 'Ruang Seminar B-302',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung B Lantai 3'],
            ['id' => 3,  'IC' => 'AST-003', 'nama' => 'Ruang Seminar A-201',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung A Lantai 2'],
            ['id' => 4,  'IC' => 'AST-004', 'nama' => 'Ruang Seminar C-309',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung C Lantai 3'],
            ['id' => 5,  'IC' => 'AST-005', 'nama' => 'Ruang Seminar A-305',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung A Lantai 3'],
            ['id' => 6,  'IC' => 'AST-006', 'nama' => 'Ruang Seminar B-305',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung B Lantai 3'],
            ['id' => 7,  'IC' => 'AST-007', 'nama' => 'Ruang Seminar C-312',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung C Lantai 3'],
            ['id' => 8,  'IC' => 'AST-008', 'nama' => 'Folding Table',               'jumlah' => 10, 'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Umum'],
            ['id' => 9,  'IC' => 'AST-009', 'nama' => 'Folding Chair',               'jumlah' => 20, 'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Umum'],
            ['id' => 10, 'IC' => 'AST-010', 'nama' => 'Bola Lampu Visalux',        'jumlah' => 18, 'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Sarpras'],
            ['id' => 11, 'IC' => 'AST-011', 'nama' => 'Proyektor Acer',            'jumlah' => 9,  'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Gudang Multimedia'],
            ['id' => 12, 'IC' => 'AST-012', 'nama' => 'Proyektor Infocus',         'jumlah' => 8,  'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Gudang Multimedia'],
            ['id' => 13, 'IC' => 'AST-013', 'nama' => 'Speaker Aktif JBL',         'jumlah' => 12, 'type' => 'barang',  'category_id' => $catAudio,        'location' => 'Gudang Multimedia'],
            ['id' => 14, 'IC' => 'AST-014', 'nama' => 'Laptop Asus Vivobook',      'jumlah' => 14, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer'],
            ['id' => 15, 'IC' => 'AST-015', 'nama' => 'Microphone Wireless Shure', 'jumlah' => 23, 'type' => 'barang',  'category_id' => $catAudio,        'location' => 'Gudang Multimedia'],
            ['id' => 16, 'IC' => 'AST-016', 'nama' => 'Tripod Kamera',             'jumlah' => 8,  'type' => 'barang',  'category_id' => $catMultimedia,   'location' => 'Laboratorium Multimedia'],
            ['id' => 17, 'IC' => 'AST-017', 'nama' => 'Mouse Gaming Logitech',     'jumlah' => 55, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer'],
            ['id' => 18, 'IC' => 'AST-018', 'nama' => 'Keyboard Mechanical Razer', 'jumlah' => 30, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer'],
            ['id' => 19, 'IC' => 'AST-019', 'nama' => 'Headset Gaming HyperX',     'jumlah' => 40, 'type' => 'barang',  'category_id' => $catAudio,        'location' => 'Laboratorium Komputer'],
            ['id' => 20, 'IC' => 'AST-020', 'nama' => 'Monitor LED Samsung',       'jumlah' => 25, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer'],
            ['id' => 21, 'IC' => 'AST-021', 'nama' => 'Printer Laser HP',          'jumlah' => 15, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Ruang Administrasi'],
            ['id' => 22, 'IC' => 'AST-022', 'nama' => 'Scanner Canon',             'jumlah' => 10, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Ruang Administrasi'],

            // Data tambahan khusus ItemSeeder
            ['id' => 23, 'IC' => 'AST-023', 'nama' => 'Ruang Rapat D-101',         'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung D Lantai 1'],
            ['id' => 24, 'IC' => 'AST-024', 'nama' => 'Kamera DSLR Canon EOS',     'jumlah' => 6,  'type' => 'barang',  'category_id' => $catMultimedia,   'location' => 'Laboratorium Multimedia'],
            ['id' => 25, 'IC' => 'AST-025', 'nama' => 'Kabel HDMI 10m',            'jumlah' => 25, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Gudang Multimedia'],
            ['id' => 26, 'IC' => 'AST-026', 'nama' => 'Papan Tulis Portable',      'jumlah' => 5,  'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Umum'],
        ];

        foreach ($rows as $row) {
            Item::updateOrCreate(
                ['id' => $row['id']],
                array_merge($row, [
                    'stock_total'      => $row['jumlah'],
                    'stock_available'  => $row['jumlah'],
                    'condition_status' => 'baik',
                    'specifications'   => null,
                    'photo_path'       => null,
                ])
            );
        }
    }
}