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
        Schema::create('financial_adjustments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('import_row_id')
                ->unique()
                ->constrained('import_rows');
            $table->foreignId('related_order_id')
                ->nullable()
                ->constrained('orders');

            $table->string('related_order_code', 50); // snapshot in the excel file

            $table->dateTime('adjusted_at');
            $table->dateTime('original_order_paid_at')->nullable();

            $table->string('adjustment_type', 100)->nullable();
            $table->text('adjustment_reason')->nullable();

            $table->decimal('amount', 15, 2);

            $table->timestamp('created_at')->nullable();

            $table->index('adjusted_at');
            $table->index('related_order_code');
            $table->index('adjustment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_adjustments');
    }
};
