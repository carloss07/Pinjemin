<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'kode_peminjaman',
        'nim',
        'IC',
        'mulai_pinjam',
        'batas_kembali',
        'waktu_pengembalian',
        'jumlah',
        'keperluan',
        'foto_identitas',
        'foto_barang',
        'foto_penyerahan',
        'kondisi_barang',
        'denda',
        'catatan_pengembalian',
        'foto_pengembalian',
        'status',
    ];

    // Relasi ke tabel mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim');
    }

    // Relasi ke tabel item
    public function item()
    {
        return $this->belongsTo(Item::class, 'IC');
    }
}