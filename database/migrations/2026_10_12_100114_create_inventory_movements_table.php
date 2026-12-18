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
    Schema::create('inventory_movements', function (Blueprint $table) {
        $table->id();

        $table->foreignId('item_id')
            ->constrained('items')
            ->restrictOnDelete();

        $table->string('movement_type', 30);

        $table->unsignedInteger('quantity');

        $table->string('reference_type', 50);
        $table->unsignedBigInteger('reference_id');

        $table->date('movement_date');

        $table->text('remarks')->nullable();

        $table->timestamps();

        $table->unique(
            ['reference_type', 'reference_id', 'item_id', 'movement_type'],
            'inventory_reference_unique'
        );

        $table->index(
            ['item_id', 'movement_date'],
            'inventory_item_date_idx'
        );
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
