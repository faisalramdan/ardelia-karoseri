<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->string('customer_type', 30)
                ->nullable()
                ->after('customer_code');

            $table->string('email', 255)
                ->nullable()
                ->after('customer_name');

            $table->index(
                'customer_type',
                'customers_customer_type_index'
            );

        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->dropIndex(
                'customers_customer_type_index'
            );

            $table->dropColumn([
                'customer_type',
                'email',
            ]);

        });
    }
};
