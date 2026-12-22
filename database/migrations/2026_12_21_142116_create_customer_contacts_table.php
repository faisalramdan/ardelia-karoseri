<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customer_contacts', function (Blueprint $table) {

            $table->id();

            // ==========================================
            // RELATIONSHIP CUSTOMER
            // ==========================================

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            // ==========================================
            // INFORMASI KONTAK / PIC
            // ==========================================

            $table->string('contact_name', 255);

            $table->string('position', 100)
                ->nullable();

            $table->string('phone', 30)
                ->nullable();

            // ==========================================
            // USER TRACKING
            // ==========================================

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // ==========================================
            // TIMESTAMPS
            // ==========================================

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_contacts');
    }
};
