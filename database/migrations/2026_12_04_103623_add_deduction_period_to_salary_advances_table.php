<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_advances', function (Blueprint $table) {
            $table->unsignedTinyInteger('deduction_month')
                ->nullable()
                ->after('advance_date');

            $table->unsignedSmallInteger('deduction_year')
                ->nullable()
                ->after('deduction_month');
        });
    }

    public function down(): void
    {
        Schema::table('salary_advances', function (Blueprint $table) {
            $table->dropColumn([
                'deduction_month',
                'deduction_year',
            ]);
        });
    }
};