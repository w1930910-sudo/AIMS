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
        Schema::create('amazon_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->string('sku')->nullable();
            $table->string('asin')->nullable();
            $table->enum('movement_direction', ['in', 'out']);
            $table->integer('quantity')->comment('Always stored as a positive number');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('source')->default('cron-get-all-inventory');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['item_id', 'created_at']);
            $table->index(['asin', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amazon_stock_movements');
    }
};
