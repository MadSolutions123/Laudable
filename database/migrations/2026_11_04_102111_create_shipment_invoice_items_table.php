
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_invoice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shipment_invoice_id')
                ->constrained('shipment_invoices')
                ->cascadeOnDelete();

            $table->foreignId('item_id')
                ->nullable()
                ->constrained('items')
                ->nullOnDelete();

            $table->string('product_code')->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('lot_no')->nullable();

            $table->decimal('quantity', 12, 2)->default(0);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('line_total', 14, 2)->default(0);

            $table->unsignedInteger('line_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_invoice_items');
    }
};
