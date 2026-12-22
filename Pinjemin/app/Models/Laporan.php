<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $fillable = ['nama_laporan', 'tanggal_awal', 'tanggal_akhir', 'path'];

    protected function casts(): array
    {
        return [
            'tanggal_awal'  => 'date:Y-m-d',
            'tanggal_akhir' => 'date:Y-m-d',
        ];
    }
}
