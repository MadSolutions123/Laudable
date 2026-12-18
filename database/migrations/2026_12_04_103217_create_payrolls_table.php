<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();

            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');

            $table->unsignedInteger('total_employees')->default(0);
            $table->decimal('total_net_salary', 14, 2)->default(0);

            $table->string('status')->default('Draft');

            $table->timestamps();

            $table->unique(['month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};