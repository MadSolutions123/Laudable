
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();

            $table->string('repair_no')->unique();

            $table->foreignId('vendor_id')
                ->constrained('vendors')
                ->restrictOnDelete();

            $table->date('dispatch_date');

            $table->string('status')->default('Pending');

            $table->text('remarks')->nullable();

            $table->timestamps();
        });

        Schema::create('repair_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('repair_id')
                ->constrained('repairs')
                ->cascadeOnDelete();

            $table->foreignId('goods_receipt_item_id')
                ->constrained('goods_receipt_items')
                ->restrictOnDelete();

            $table->unsignedInteger('sent_qty');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique([
                'repair_id',
                'goods_receipt_item_id'
            ]);
        });

        Schema::create('repair_returns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('repair_item_id')
                ->constrained('repair_items')
                ->restrictOnDelete();

            $table->date('return_date');

            $table->unsignedInteger('repaired_qty')
                ->default(0);

            $table->unsignedInteger('replaced_qty')
                ->default(0);

            $table->unsignedInteger('rejected_qty')
                ->default(0);

            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_returns');
        Schema::dropIfExists('repair_items');
        Schema::dropIfExists('repairs');
    }
};
