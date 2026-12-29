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
        Schema::table('job_orders', function (Blueprint $table) {
            $table->string('consumer_name', 150)->nullable();
            $table->string('ppn_status', 20)->nullable();
            $table->decimal('karoseri_price', 18, 2)->nullable();
            $table->decimal('price_difference', 18, 2)->nullable();
            $table->text('job_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropColumn([
                'consumer_name',
                'ppn_status',
                'karoseri_price',
                'price_difference',
                'job_description',
            ]);
        });
    }
};
