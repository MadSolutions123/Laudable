<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_invoice_items', function (Blueprint $table) {
            $table->decimal('unit_price', 15, 6)->default(0)->change();
        });
    }

    public function down(): void
    {
        // Intentionally keep six-decimal precision to avoid truncating saved rates.
    }
};
