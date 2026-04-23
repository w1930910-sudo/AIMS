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
            $table->string('BuyerEmail')->nullable();
            $table->string('AmazonOrderId')->unique();
            $table->string('EarliestDeliveryDate')->nullable();
            $table->string('EarliestShipDate')->nullable();
            $table->string('OrderStatus')->nullable();
            $table->string('NumberOfItemsShipped')->nullable();
            $table->string('OrderType')->nullable();
            $table->string('FulfillmentChannel')->nullable();
            $table->string('NumberOfItemsUnshipped')->nullable();
            $table->string('LatestShipDate')->nullable();
            $table->string('ShipServiceLevel')->nullable();
            $table->string('DefaultShipFromLocationAddress_AddressLine1')->nullable();
            $table->string('DefaultShipFromLocationAddress_AddressLine2')->nullable();
            $table->string('DefaultShipFromLocationAddress_PostalCode')->nullable();
            $table->string('DefaultShipFromLocationAddress_City')->nullable();
            $table->string('DefaultShipFromLocationAddress_CountryCode')->nullable();
            $table->string('DefaultShipFromLocationAddress_Name')->nullable();
            $table->string('MarketplaceId')->nullable();
            $table->string('LatestDeliveryDate')->nullable();
            $table->string('PurchaseDate')->nullable();
            $table->string('ShippingAddress_PostalCode')->nullable();
            $table->string('ShippingAddress_City')->nullable();
            $table->string('ShippingAddress_CountryCode')->nullable();
            $table->string('PaymentMethod')->nullable();
            $table->string('OrderTotal_CurrencyCode')->nullable();
            $table->string('OrderTotal_Amount')->nullable();
            $table->string('LastUpdateDate')->nullable();
            $table->string('ShipmentServiceLevelCategory')->nullable();
            $table->string('is_item_sync')->default('0');
            $table->string('item_sync_date')->nullable();
            $table->timestamps();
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
