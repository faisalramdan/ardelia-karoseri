<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Nama satuan (contoh: BATANG, PCS, LEMBAR)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique(); // Kode SKU (harus unik)
            $table->string('name'); // Nama Barang
            $table->string('criteria')->nullable(); // Kriteria / Kategori
            $table->foreignId('unit_id')->constrained('units')->onDelete('cascade'); // Relasi ke tabel units (Satuan)
            $table->integer('stock')->default(0); // Stok default 0
            $table->timestamps();
        });
    }
};
