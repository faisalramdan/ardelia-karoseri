<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('job_orders', function (Blueprint $table) {

            $table->id();

            // ==========================================
            // INFORMASI JOB ORDER
            // ==========================================

            $table->string('job_order_number', 30)->unique();
            $table->date('job_order_date');
            $table->string('project_type', 30);

            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('consumer_id')
                ->nullable()
                ->constrained('customers')
                ->restrictOnDelete();

            $table->string('order_number', 100)->nullable();
            $table->string('sales_name', 150)->nullable();
            $table->date('request_date')->nullable();

            // ==========================================
            // INFORMASI KENDARAAN
            // ==========================================

            $table->string('vehicle_brand', 100);
            $table->string('vehicle_type', 100)->nullable();
            $table->unsignedSmallInteger('vehicle_year')->nullable();

            $table->string('plate_number', 20)->nullable();
            $table->string('chassis_number', 100)->nullable();
            $table->string('engine_number', 100)->nullable();

            $table->date('unit_arrival_date')->nullable();
            $table->date('target_completion_date')->nullable();

            // ==========================================
            // INFORMASI PENGERJAAN
            // ==========================================

            $table->foreignId('project_id')
                ->constrained('projects')
                ->restrictOnDelete();

            $table->foreignId('pic_id')
                ->constrained('pics')
                ->restrictOnDelete();

            $table->decimal('project_price', 18, 2);
            $table->text('specification')->nullable();

            // ==========================================
            // STATUS JOB ORDER
            // ==========================================

            $table->string('status', 20)->default('active');

            // ==========================================
            // INFORMASI PENYELESAIAN
            // ==========================================

            $table->date('completion_date')->nullable();
            $table->text('completion_notes')->nullable();

            $table->foreignId('completed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('completed_at')->nullable();

            // ==========================================
            // INFORMASI PEMBATALAN
            // ==========================================

            $table->text('cancellation_reason')->nullable();

            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('cancelled_at')->nullable();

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

            $table->index('job_order_date');
            $table->index('project_type');
            $table->index('status');

            $table->index('plate_number');
            $table->index('chassis_number');
            $table->index('engine_number');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_orders');
    }
};