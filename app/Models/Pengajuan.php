<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'Pengajuan';
    protected $fillable = ['nama_peminjam', 'kode_objek_peminjaman', 'nominal_denda', 'status_denda'];
}
