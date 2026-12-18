<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            // Keep a dedicated index for the purchase_order_id foreign key
            // before removing the composite unique index.
            $table->index('purchase_order_id', 'po_items_purchase_order_id_idx');
        });

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropUnique('purchase_order_items_purchase_order_id_item_id_unique');
            $table->string('image_path')->nullable()->after('amount');
        });
    }

    public function down(): void
    {
        $hasDuplicates = DB::table('purchase_order_items')
            ->select('purchase_order_id', 'item_id')
            ->groupBy('purchase_order_id', 'item_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasDuplicates) {
            throw new RuntimeException(
                'Cannot restore the unique PO/item constraint because duplicate item rows exist. Remove duplicates before rolling back this migration.'
            );
        }

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropColumn('image_path');
            $table->unique(
                ['purchase_order_id', 'item_id'],
                'purchase_order_items_purchase_order_id_item_id_unique'
            );
            $table->dropIndex('po_items_purchase_order_id_idx');
        });
    }
};
