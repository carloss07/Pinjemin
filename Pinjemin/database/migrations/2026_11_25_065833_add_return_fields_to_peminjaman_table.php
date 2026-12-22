<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dateTime('waktu_pengembalian')->nullable()->after('batas_kembali');
            $table->string('kondisi_barang')->nullable()->after('foto_penyerahan');
            $table->unsignedBigInteger('denda')->default(0)->after('kondisi_barang');
            $table->text('catatan_pengembalian')->nullable()->after('denda');
            $table->string('foto_pengembalian')->nullable()->after('catatan_pengembalian');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn([
                'waktu_pengembalian',
                'kondisi_barang',
                'denda',
                'catatan_pengembalian',
                'foto_pengembalian',
            ]);
        });
    }
};
