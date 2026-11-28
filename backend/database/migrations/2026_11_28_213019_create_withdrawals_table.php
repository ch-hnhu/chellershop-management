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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();

            $table->dateTime('withdrawn_at');

            $table->decimal('withdrawal_amount', 15, 2);
            $table->decimal('withdrawal_fee', 15, 2)->default(0.00);
            $table->decimal('received_amount', 15, 2)->nullable();

            $table->string('bank_reference', 100)->nullable();
            $table->string('status', 50)->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('withdrawn_at');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
