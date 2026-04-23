<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('user_id')->nullable()->comment('User who performed the action');
            $table->enum('movement_type', ['sale', 'purchase_received', 'adjustment', 'return', 'damage', 'transfer']);
            $table->integer('quantity')->comment('Positive for additions, negative for reductions');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('amazon_order_id')->nullable()->comment('Link to Amazon order if applicable');
            $table->unsignedBigInteger('purchase_order_id')->nullable()->comment('Link to purchase order if applicable');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
