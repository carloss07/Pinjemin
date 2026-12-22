<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Elektronik',
            'Multimedia',
            'Ruangan',
            'Audio',
            'Perlengkapan',
        ];

        foreach ($categories as $name) {
            DB::table('categories')->updateOrInsert(
                ['name' => $name],
                [
                    'name'       => $name,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}