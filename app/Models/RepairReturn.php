<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairReturn extends Model
{
    protected $fillable = [
        'repair_item_id',
        'return_date',
        'repaired_qty',
        'replaced_qty',
        'rejected_qty',
        'remarks',
    ];

    protected $casts = [
        'return_date' => 'date',
    ];

    public function repairItem(): BelongsTo
    {
        return $this->belongsTo(RepairItem::class);
    }
}
