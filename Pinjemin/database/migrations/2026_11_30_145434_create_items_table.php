<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('item')) {
            return;
        }

        Schema::create('item', function (Blueprint $table) {
            $table->id();
            $table->string('IC', 30)->unique();
            $table->string('nama', 200);
            $table->integer('jumlah')->default(1);
            $table->enum('type', ['barang', 'ruangan'])->default('barang');
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->string('location', 150)->nullable();
            $table->unsignedInteger('stock_total')->default(1);
            $table->unsignedInteger('stock_available')->default(1);
            $table->enum('condition_status', ['baik', 'perawatan', 'rusak'])->default('baik');
            $table->text('specifications')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item');
    }
};