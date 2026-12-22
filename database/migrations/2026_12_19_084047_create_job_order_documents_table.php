<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('job_order_documents', function (Blueprint $table) {

            $table->id();

            // ==========================================
            // RELASI JOB ORDER
            // ==========================================

            $table->foreignId('job_order_id')
                ->constrained('job_orders')
                ->restrictOnDelete();

            // ==========================================
            // INFORMASI DOKUMEN
            // ==========================================

            $table->string('document_name', 255);
            $table->string('document_type', 30)->default('other');

            $table->string('original_name', 255);
            $table->string('file_path', 500);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');

            $table->text('description')->nullable();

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

            $table->timestamps();

            // ==========================================
            // DATABASE INDEX
            // ==========================================

            $table->index('document_type');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_order_documents');
    }
};