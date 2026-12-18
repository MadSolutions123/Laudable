<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepairItem extends Model
{
    protected $fillable = [
        'repair_id',
        'goods_receipt_item_id',
        'sent_qty',
        'remarks',
    ];

    public function repair(): BelongsTo
    {
        return $this->belongsTo(Repair::class);
    }

    public function goodsReceiptItem(): BelongsTo
    {
        return $this->belongsTo(GoodsReceiptItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(RepairReturn::class);
    }
}
