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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            $table->string('shopee_product_id', 50)->nullable();
            $table->string('product_name_snapshot')->nullable();
            $table->string('sku_product_snapshot', 100)->nullable();
            $table->string('sku_variant_snapshot', 100)->nullable();
            $table->string('variant_name_snapshot')->nullable();

            $table->unsignedInteger('quantity');
            $table->unsignedInteger('returned_quantity')->default(0);

            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('purchase_price_snapshot', 15, 2)->nullable();

            $table->timestamps();

            $table->index([
                'order_id',
                'product_id',
                'product_variant_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
