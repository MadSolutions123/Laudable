<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentInvoiceItem extends Model
{
    protected $casts = [
        'unit_price' => 'decimal:6',
        'line_total' => 'decimal:2',
    ];

    protected $fillable = [
        'shipment_invoice_id',
        'item_id',
        'product_code',
        'category',
        'description',
        'lot_no',
        'quantity',
        'unit_price',
        'line_total',
        'line_order',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(ShipmentInvoice::class, 'shipment_invoice_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
