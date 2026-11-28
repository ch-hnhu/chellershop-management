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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('shopee_order_id', 50)->unique();
            $table->string('package_code', 100)->nullable();

            $table->string('payment_method', 100)->nullable();

            $table->dateTime('ordered_at')->nullable();
            $table->dateTime('payment_completed_at')->nullable();

            $table->timestamps();

            $table->index('payment_completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
