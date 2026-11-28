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
        Schema::create('service_fee_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('import_row_id')
                ->unique()
                ->constrained('import_rows');

            $table->string('order_code', 50); // snapshot in the excel file

            $table->decimal('infrastructure_fee', 15, 2)->nullable();

            $table->timestamp('created_at')->nullable();

            $table->index('order_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_fee_details');
    }
};
