<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $t) {
            $t->id();
            $t->string('nomor')->unique();
            $t->unsignedSmallInteger('tahun');
            $t->unsignedInteger('urut');
            $t->date('tanggal');
            $t->foreignId('permintaan_pembelian_id')->constrained('permintaan_pembelian');
            // Berisi id permintaan selama PO aktif, NULL bila PO dibatalkan.
            // Unique: 1 permintaan hanya boleh punya 1 PO aktif.
            $t->unsignedBigInteger('pp_aktif')->nullable()->unique();
            $t->foreignId('supplier_id')->constrained('suppliers');
            $t->string('referensi')->nullable();
            $t->text('keterangan');
            $t->decimal('subtotal', 18, 2)->default(0);
            $t->decimal('diskon', 18, 2)->default(0);
            $t->decimal('ongkir', 18, 2)->default(0);
            $t->decimal('total', 18, 2)->default(0);
            $t->string('status')->default('pending'); // pending, completed, cancelled
            $t->foreignId('diproses_oleh')->nullable()->constrained('users');
            $t->timestamp('diproses_pada')->nullable();
            $t->text('alasan')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users');
            $t->foreignId('updated_by')->nullable()->constrained('users');
            $t->timestamps();
            $t->unique(['tahun', 'urut']);
        });

        Schema::create('purchase_order_details', function (Blueprint $t) {
            $t->id();
            $t->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('item_id')->constrained('items');
            $t->string('satuan');
            $t->decimal('qty_permintaan', 12, 2);
            $t->decimal('qty', 12, 2);
            $t->decimal('harga', 18, 2);
            $t->decimal('jumlah', 18, 2);
            $t->string('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_details');
        Schema::dropIfExists('purchase_orders');
    }
};
