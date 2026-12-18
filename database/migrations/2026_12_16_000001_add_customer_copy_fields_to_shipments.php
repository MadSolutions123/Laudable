<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('packing_list_name', 150)->nullable()->after('shipment_no');
            $table->unsignedBigInteger('parent_shipment_id')->nullable()->after('packing_list_name');
            $table->index('parent_shipment_id');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropIndex(['parent_shipment_id']);
            $table->dropColumn(['packing_list_name', 'parent_shipment_id']);
        });
    }
};
