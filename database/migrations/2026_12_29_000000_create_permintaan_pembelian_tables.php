<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('permintaan_pembelian', function (Blueprint $t) {
            $t->id();
            $t->string('nomor')->unique();
            $t->unsignedSmallInteger('tahun');
            $t->unsignedInteger('urut');
            $t->date('tanggal');
            $t->text('keperluan');
            $t->text('catatan');
            $t->string('status')->default('pending'); // pending, approved, rejected, selesai
            $t->foreignId('pemohon_id')->constrained('users');
            $t->foreignId('diproses_oleh')->nullable()->constrained('users');
            $t->timestamp('diproses_pada')->nullable();
            $t->text('alasan')->nullable();
            $t->timestamps();
            $t->unique(['tahun', 'urut']);
        });

        Schema::create('permintaan_pembelian_detail', function (Blueprint $t) {
            $t->id();
            $t->foreignId('permintaan_pembelian_id')->constrained('permintaan_pembelian')->cascadeOnDelete();
            $t->foreignId('item_id')->constrained('items');
            $t->decimal('stok_saat_ini', 12, 2)->default(0);
            $t->string('satuan');
            $t->decimal('qty', 12, 2);
            $t->string('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_pembelian_detail');
        Schema::dropIfExists('permintaan_pembelian');
    }
};
