<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ItemSeeder::class,
            MahasiswaSeeder::class,
            PeminjamanSeeder::class,
            LaporanSeeder::class,
        ]);
    }
}