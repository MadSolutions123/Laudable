<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShipmentInvoice extends Model
{
    protected $fillable = [
        'shipment_id',
        'invoice_type',
        'invoice_no',
        'invoice_date',
        'fi_no',
        'customer_name',
        'customer_address',
        'currency',
        'destination',
        'awb_no',
        'awb_date',
        'payment_terms',
        'remarks',
        'status',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'awb_date' => 'date',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentInvoiceItem::class);
    }
}
