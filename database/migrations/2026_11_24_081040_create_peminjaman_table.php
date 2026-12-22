<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman', 20)->unique(); // Contoh: PJM-1001
            $table->foreignId('nim')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('IC');
            $table->dateTime('mulai_pinjam');
            $table->dateTime('batas_kembali');
            $table->integer('jumlah')->default(1);
            $table->text('keperluan')->nullable();
            $table->string('foto_identitas')->nullable();
            $table->string('foto_barang')->nullable();
            $table->enum('status', [
                'pending',
                'approved',
                'borrowed',
                'overdue',
                'returned',
                'rejected',
                'canceled'
            ])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};