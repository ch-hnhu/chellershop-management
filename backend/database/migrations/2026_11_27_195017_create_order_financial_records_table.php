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
        Schema::create('order_financial_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders');
            $table->foreignId('order_item_id')
                ->nullable()
                ->constrained('order_items');
            $table->foreignId('import_row_id')
                ->unique()
                ->constrained('import_rows');

            $table->string('record_level', 20); // order or sku

            // Revenue and refunds
            $table->decimal('total_paid_amount', 15, 2)->nullable();
            $table->decimal('product_amount', 15, 2)->nullable();
            $table->decimal('refund_amount', 15, 2)->nullable();

            // Shipping
            $table->decimal('buyer_shipping_fee', 15, 2)->nullable();
            $table->decimal('actual_shipping_fee', 15, 2)->nullable();
            $table->decimal('shopee_shipping_subsidy', 15, 2)->nullable();
            $table->decimal('return_shipping_fee', 15, 2)->nullable();
            $table->decimal('piship_shipping_refund', 15, 2)->nullable();
            $table->decimal('failed_delivery_return_shipping_fee', 15, 2)->nullable();

            // Discounts and subsidies
            $table->decimal('shopee_product_subsidy', 15, 2)->nullable();
            $table->decimal('seller_voucher_discount', 15, 2)->nullable();
            $table->decimal('seller_cofunded_discount', 15, 2)->nullable();
            $table->decimal('seller_coin_cashback', 15, 2)->nullable();
            $table->decimal('seller_cofunded_coin_cashback', 15, 2)->nullable();

            // Shopee fees
            $table->decimal('fixed_fee', 15, 2)->nullable();
            $table->decimal('service_fee', 15, 2)->nullable();
            $table->decimal('transaction_fee', 15, 2)->nullable();
            $table->decimal('affiliate_commission', 15, 2)->nullable();
            $table->decimal('piship_service_fee', 15, 2)->nullable();
            $table->decimal('automatic_topup_fee', 15, 2)->nullable();

            // Taxes
            $table->decimal('vat', 15, 2)->nullable();
            $table->decimal('personal_income_tax', 15, 2)->nullable();

            // Other charges and compensation
            $table->decimal('buyer_installation_fee', 15, 2)->nullable();
            $table->decimal('actual_installation_fee', 15, 2)->nullable();
            $table->decimal('trade_in_bonus', 15, 2)->nullable();

            // Buyer payment information
            $table->decimal('buyer_paid_amount', 15, 2)->nullable();
            $table->string('buyer_payment_method', 100)->nullable();

            $table->timestamp('created_at')->nullable();

            $table->index('order_id');
            $table->index('order_item_id');
            $table->index('record_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_financial_records');
    }
};
