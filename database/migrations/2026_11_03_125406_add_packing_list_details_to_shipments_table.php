
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('invoice_no')->nullable();
            $table->date('invoice_date')->nullable();
            $table->string('awb_no')->nullable();
            $table->date('awb_date')->nullable();
            $table->string('destination')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'invoice_no',
                'invoice_date',
                'awb_no',
                'awb_date',
                'destination',
            ]);
        });
    }
};
