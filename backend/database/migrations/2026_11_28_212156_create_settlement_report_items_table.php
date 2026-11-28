<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settlement_report_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('settlement_report_id')
                ->constrained('settlement_reports');

            $table->string('metric_code', 100); // e.g., "Tổng doanh thu", "Phụ phí", "Thuế", etc.
            $table->decimal('amount', 15, 2)->nullable();

            $table->timestamp('created_at')->nullable();

            $table->unique([
                'settlement_report_id',
                'metric_code'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settlement_report_items');
    }
};
