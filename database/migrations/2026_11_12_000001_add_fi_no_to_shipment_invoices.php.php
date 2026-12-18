<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_invoices', function (Blueprint $table) {
            $table->string('fi_no')->nullable()->after('invoice_date');
        });
    }

    public function down(): void
    {
        Schema::table('shipment_invoices', function (Blueprint $table) {
            $table->dropColumn('fi_no');
        });
    }
};
