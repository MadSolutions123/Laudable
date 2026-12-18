<?php

namespace App\Console\Commands;

use App\Models\GoodsReceiptItem;
use App\Models\InventoryMovement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillGrnInventory extends Command
{
    protected $signature = 'inventory:backfill-grns';

    protected $description =
        'Create missing inventory entries from accepted GRN items';

    public function handle(): int
    {
        $created = 0;
        $skipped = 0;

        GoodsReceiptItem::with([
            'goodsReceipt',
            'purchaseOrderItem'
        ])
        ->orderBy('id')
        ->chunkById(100, function ($rows) use (&$created, &$skipped) {

            foreach ($rows as $row) {

                if ($row->accepted_qty <= 0) {
                    continue;
                }

                DB::transaction(function () use (
                    $row,
                    &$created,
                    &$skipped
                ) {
                    $movement = InventoryMovement::firstOrCreate(
                        [
                            'reference_type' => 'GRN',
                            'reference_id' => $row->id,
                            'item_id' => $row->purchaseOrderItem->item_id,
                            'movement_type' => 'IN',
                        ],
                        [
                            'quantity' => $row->accepted_qty,
                            'movement_date' =>
                                $row->goodsReceipt->receipt_date,
                            'remarks' =>
                                'Accepted goods from '
                                . $row->goodsReceipt->grn_no,
                        ]
                    );

                    if ($movement->wasRecentlyCreated) {
                        $created++;
                    } else {
                        $skipped++;
                    }
                });
            }
        });

        $this->info("Inventory movements created: {$created}");
        $this->info("Existing movements skipped: {$skipped}");

        return self::SUCCESS;
    }
}
