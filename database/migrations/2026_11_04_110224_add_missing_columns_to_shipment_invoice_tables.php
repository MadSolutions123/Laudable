
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_invoices', function (Blueprint $table) {
            $table->foreignId('shipment_id')
                ->after('id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            $table->string('invoice_type', 30);
            $table->string('invoice_no')->nullable();
            $table->date('invoice_date')->nullable();
            $table->string('customer_name')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('currency', 10)->nullable();
            $table->string('destination')->nullable();
            $table->string('awb_no')->nullable();
            $table->date('awb_date')->nullable();
            $table->text('payment_terms')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->default('draft');

            $table->unique(
                ['shipment_id', 'invoice_type'],
                'shipment_invoice_type_unique'
            );
        });

        Schema::table('shipment_invoice_items', function (Blueprint $table) {
            $table->foreignId('shipment_invoice_id')
                ->after('id')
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
        });
    }

    public function down(): void
    {
        Schema::table('shipment_invoice_items', function (Blueprint $table) {
            $table->dropForeign(['shipment_invoice_id']);
            $table->dropForeign(['item_id']);
        });

        Schema::table('shipment_invoices', function (Blueprint $table) {
            $table->dropUnique('shipment_invoice_type_unique');
            $table->dropForeign(['shipment_id']);
        });

        Schema::table('shipment_invoice_items', function (Blueprint $table) {
            $table->dropColumn([
                'shipment_invoice_id',
                'item_id',
                'product_code',
                'category',
                'description',
                'lot_no',
                'quantity',
                'unit_price',
                'line_total',
                'line_order',
            ]);
        });

        Schema::table('shipment_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'shipment_id',
                'invoice_type',
                'invoice_no',
                'invoice_date',
                'customer_name',
                'customer_address',
                'currency',
                'destination',
                'awb_no',
                'awb_date',
                'payment_terms',
                'remarks',
                'status',
            ]);
        });
    }
};
