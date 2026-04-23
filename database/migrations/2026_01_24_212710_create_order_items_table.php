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
            $table->string('AmazonOrderId')->nullable();
            $table->string('OrderItemId')->unique();
            $table->string('NumberOfItems')->nullable();
            $table->string('ItemTax_CurrencyCode')->nullable();
            $table->string('ItemTax_Amount')->nullable();
            $table->string('QuantityShipped')->nullable();
            $table->string('ItemPrice_CurrencyCode')->nullable();
            $table->string('ItemPrice_Amount')->nullable();
            $table->string('ASIN')->nullable();
            $table->string('SellerSKU')->nullable();
            $table->string('Title')->nullable();
            $table->string('ShippingTax_CurrencyCode')->nullable();
            $table->string('ShippingTax_Amount')->nullable();
            $table->string('IsGift')->nullable();
            $table->string('ShippingPrice_CurrencyCode')->nullable();
            $table->string('ShippingPrice_Amount')->nullable();
            $table->string('ShippingDiscount_CurrencyCode')->nullable();
            $table->string('ShippingDiscount_Amount')->nullable();
            $table->string('ShippingDiscountTax_CurrencyCode')->nullable();
            $table->string('ShippingDiscountTax_Amount')->nullable();
            $table->string('ConditionSubtypeId')->nullable();
            $table->string('IsTransparency')->nullable();
            $table->string('QuantityOrdered')->nullable();
            $table->string('PromotionDiscountTax_CurrencyCode')->nullable();
            $table->string('PromotionDiscountTax_Amount')->nullable();
            $table->string('ConditionId')->nullable();
            $table->string('PromotionDiscount_CurrencyCode')->nullable();
            $table->string('PromotionDiscount_Amount')->nullable();
            $table->timestamps();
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
