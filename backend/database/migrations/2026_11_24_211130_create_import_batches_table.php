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
        Schema::create('import_batches', function (Blueprint $table) {
            $table->id();
            $table->string('file_name')->nullable();
            $table->string('file_hash', 64)->nullable();
            $table->string('report_type', 50)->nullable();

            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();

            $table->dateTime('imported_at')->nullable();
            $table->string('status', 30)->nullable();

            $table->timestamp('created_at')->nullable();

            $table->index('file_hash');
            $table->index('report_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_batches');
    }
};
