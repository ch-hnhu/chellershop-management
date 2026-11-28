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
        Schema::create('shipping_fee_discrepancies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('import_row_id')
                ->unique()
                ->constrained('import_rows');

            $table->string('order_code', 50); // snapshot in the excel file

            $table->decimal('estimated_shipping_fee', 15, 2)->nullable();
            $table->decimal('actual_shipping_fee', 15, 2)->nullable();
            $table->decimal('difference', 15, 2)->nullable();

            $table->text('reason')->nullable();

            $table->timestamp('created_at')->nullable();

            $table->index('order_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_fee_discrepancies');
    }
};
