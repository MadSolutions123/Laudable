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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_no')->unique();
            $table->string('po_no')->unique();

            $table->foreignId('vendor_id')
                  ->constrained('vendors')
                  ->restrictOnDelete();

            $table->date('order_date');

            $table->date('expected_delivery_date')->nullable();

            $table->enum('status', [
                'Open',
                'Partial',
                'Completed',
                'Cancelled'
            ])->default('Open');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
