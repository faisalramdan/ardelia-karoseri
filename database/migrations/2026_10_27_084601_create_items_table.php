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
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            // Kolom Nama Barang
            $table->string('name');

            // Foreign Key untuk Kriteria (Bisa kosong / null)
            $table->foreignId('criteria_id')->nullable()->constrained('criterias')->onDelete('set null');

            // Kolom SKU (Unique: Tidak boleh ada SKU yang sama)
            $table->string('sku')->unique();

            // Foreign Key untuk Satuan (Bisa kosong / null)
            $table->foreignId('unit_id')->nullable()->constrained('units')->onDelete('set null');

            // Kolom Stok (Default awal adalah 0)
            $table->integer('stock')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};