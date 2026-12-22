<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // ==========================================
        // VALIDASI DATA SEBELUM PENGHAPUSAN
        // ==========================================

        $hasDifferentConsumer = DB::table('job_orders')
            ->whereNotNull('consumer_id')
            ->where(function ($query) {
                $query->whereNull('customer_id')
                    ->orWhereColumn(
                        'customer_id',
                        '!=',
                        'consumer_id'
                    );
            })
            ->exists();

        if ($hasDifferentConsumer) {
            throw new \RuntimeException(
                'Penghapusan consumer_id dibatalkan karena terdapat data Konsumen yang berbeda dengan Customer.'
            );
        }

        // ==========================================
        // HAPUS FOREIGN KEY
        // ==========================================

        Schema::table('job_orders', function (Blueprint $table) {

            $table->dropForeign(
                'job_orders_consumer_id_foreign'
            );

        });

        // ==========================================
        // HAPUS KOLOM CONSUMER
        // ==========================================

        Schema::table('job_orders', function (Blueprint $table) {

            $table->dropColumn('consumer_id');

        });
    }

    public function down(): void
    {
        Schema::table('job_orders', function (Blueprint $table) {

            $table->foreignId('consumer_id')
                ->nullable()
                ->after('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

        });
    }
};
