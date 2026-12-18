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
        
Schema::create('goods_receipts', function (Blueprint $table) {
    $table->id();

    $table->string('grn_no')->unique();

    $table->foreignId('purchase_order_id')
          ->constrained('purchase_orders')
          ->restrictOnDelete();

    $table->date('receipt_date');

    $table->string('delivery_challan_no')->nullable();

    $table->string('received_by')->nullable();

    $table->text('remarks')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goods_receipts');
    }
};
