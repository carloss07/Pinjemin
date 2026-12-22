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
            ['id' => 1,  'IC' => 'AST-001', 'nama' => 'Ruang Seminar B-301',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung B Lantai 3',      'specifications' => 'Kapasitas 60 orang, 2 AC, proyektor gantung, whiteboard, sound system'],
            ['id' => 2,  'IC' => 'AST-002', 'nama' => 'Ruang Seminar B-302',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung B Lantai 3',      'specifications' => 'Kapasitas 50 orang, 2 AC, smart TV 65 inch, whiteboard'],
            ['id' => 3,  'IC' => 'AST-003', 'nama' => 'Ruang Seminar A-201',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung A Lantai 2',      'specifications' => 'Kapasitas 40 orang, 1 AC, proyektor, meja diskusi'],
            ['id' => 4,  'IC' => 'AST-004', 'nama' => 'Ruang Seminar C-309',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung C Lantai 3',      'specifications' => 'Kapasitas 80 orang, 2 AC, panggung mini, proyektor, sound system'],
            ['id' => 5,  'IC' => 'AST-005', 'nama' => 'Ruang Seminar A-305',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung A Lantai 3',      'specifications' => 'Kapasitas 45 orang, 2 AC, proyektor, whiteboard'],
            ['id' => 6,  'IC' => 'AST-006', 'nama' => 'Ruang Seminar B-305',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung B Lantai 3',      'specifications' => 'Kapasitas 50 orang, 2 AC, proyektor, sound system standar'],
            ['id' => 7,  'IC' => 'AST-007', 'nama' => 'Ruang Seminar C-312',       'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung C Lantai 3',      'specifications' => 'Kapasitas 60 orang, 2 AC, proyektor, mic wireless 2 unit'],
            ['id' => 8,  'IC' => 'AST-008', 'nama' => 'Folding Table',             'jumlah' => 10, 'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Umum',            'specifications' => 'Ukuran 120 x 60 cm, rangka besi lipat, permukaan kayu lapis'],
            ['id' => 9,  'IC' => 'AST-009', 'nama' => 'Folding Chair',             'jumlah' => 20, 'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Umum',            'specifications' => 'Kursi lipat rangka baja ringan dengan bantalan duduk busa'],
            ['id' => 10, 'IC' => 'AST-010', 'nama' => 'Bola Lampu Visalux',        'jumlah' => 18, 'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Sarpras',         'specifications' => 'LED 18W, fitting E27, cahaya putih (Cool Daylight)'],
            ['id' => 11, 'IC' => 'AST-011', 'nama' => 'Proyektor Acer',            'jumlah' => 9,  'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Gudang Multimedia',      'specifications' => '4000 ANSI Lumens, XGA/WXGA, input HDMI & VGA, termasuk remote'],
            ['id' => 12, 'IC' => 'AST-012', 'nama' => 'Proyektor Infocus',         'jumlah' => 8,  'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Gudang Multimedia',      'specifications' => '3800 ANSI Lumens, input HDMI & VGA, termasuk tas & kabel power'],
            ['id' => 13, 'IC' => 'AST-013', 'nama' => 'Speaker Aktif JBL',         'jumlah' => 12, 'type' => 'barang',  'category_id' => $catAudio,        'location' => 'Gudang Multimedia',      'specifications' => '12 inch, output 1000W peak, support Bluetooth & XLR/TRS'],
            ['id' => 14, 'IC' => 'AST-014', 'nama' => 'Laptop Asus Vivobook',      'jumlah' => 14, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer',  'specifications' => 'Intel Core i5, RAM 16GB, SSD 512GB, layar 14 inch FHD, Windows 11'],
            ['id' => 15, 'IC' => 'AST-015', 'nama' => 'Microphone Wireless Shure', 'jumlah' => 23, 'type' => 'barang',  'category_id' => $catAudio,        'location' => 'Gudang Multimedia',      'specifications' => 'UHF wireless handheld, jangkauan 30m, termasuk receiver'],
            ['id' => 16, 'IC' => 'AST-016', 'nama' => 'Tripod Kamera',             'jumlah' => 8,  'type' => 'barang',  'category_id' => $catMultimedia,   'location' => 'Laboratorium Multimedia','specifications' => 'Tinggi maksimal 170 cm, bahan aluminium alloy, quick release plate'],
            ['id' => 17, 'IC' => 'AST-017', 'nama' => 'Mouse Gaming Logitech',     'jumlah' => 55, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer',  'specifications' => 'Wired USB, sensor optik 8000 DPI, 6 tombol terprogram'],
            ['id' => 18, 'IC' => 'AST-018', 'nama' => 'Keyboard Mechanical Razer', 'jumlah' => 30, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer',  'specifications' => 'Wired USB, green tactile switch, backlit RGB, layout full-size'],
            ['id' => 19, 'IC' => 'AST-019', 'nama' => 'Headset Gaming HyperX',     'jumlah' => 40, 'type' => 'barang',  'category_id' => $catAudio,        'location' => 'Laboratorium Komputer',  'specifications' => 'Over-ear, jack 3.5mm, mikrofon noise-cancelling detachable'],
            ['id' => 20, 'IC' => 'AST-020', 'nama' => 'Monitor LED Samsung',       'jumlah' => 25, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Laboratorium Komputer',  'specifications' => '24 inch Full HD (1920x1080), IPS panel, 75Hz, input HDMI & VGA'],
            ['id' => 21, 'IC' => 'AST-021', 'nama' => 'Printer Laser HP',          'jumlah' => 15, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Ruang Administrasi',     'specifications' => 'LaserJet monokrom, kecepatan cetak 22 ppm, konektivitas USB & Wi-Fi'],
            ['id' => 22, 'IC' => 'AST-022', 'nama' => 'Scanner Canon',             'jumlah' => 10, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Ruang Administrasi',     'specifications' => 'Flatbed A4, resolusi optik 2400 x 4800 dpi, koneksi USB'],

            // Data tambahan khusus ItemSeeder
            ['id' => 23, 'IC' => 'AST-023', 'nama' => 'Ruang Rapat D-101',         'jumlah' => 1,  'type' => 'ruangan', 'category_id' => $catRuangan,      'location' => 'Gedung D Lantai 1',      'specifications' => 'Kapasitas 20 orang, meja konferensi oval, 1 AC, smart TV 55 inch'],
            ['id' => 24, 'IC' => 'AST-024', 'nama' => 'Kamera DSLR Canon EOS',     'jumlah' => 6,  'type' => 'barang',  'category_id' => $catMultimedia,   'location' => 'Laboratorium Multimedia','specifications' => 'Sensor 24.1 MP APS-C, lensa kit 18-55mm, rekam video Full HD, termasuk tas'],
            ['id' => 25, 'IC' => 'AST-025', 'nama' => 'Kabel HDMI 10m',            'jumlah' => 25, 'type' => 'barang',  'category_id' => $catElektronik,   'location' => 'Gudang Multimedia',      'specifications' => 'Panjang 10 meter, dukungan resolusi 4K, konektor gold-plated'],
            ['id' => 26, 'IC' => 'AST-026', 'nama' => 'Papan Tulis Portable',      'jumlah' => 5,  'type' => 'barang',  'category_id' => $catPerlengkapan, 'location' => 'Gudang Umum',            'specifications' => 'Ukuran 120 x 90 cm, dua sisi (double-sided), roda berrem'],
        ];

        foreach ($rows as $row) {
            Item::updateOrCreate(
                ['id' => $row['id']],
                array_merge($row, [
                    'stock_total'      => $row['jumlah'],
                    'stock_available'  => $row['jumlah'],
                    'condition_status' => 'baik',
                    'photo_path'       => null,
                ])
            );
        }
    }
}