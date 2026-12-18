<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'shipment_no',
        'packing_list_name',
        'parent_shipment_id',
        'status',
        'created_by',
        'invoice_no',
        'invoice_date',
        'awb_no',
        'awb_date',
        'destination',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'awb_date' => 'date',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'parent_shipment_id');
    }

    public function customerCopy(): HasMany
    {
        return $this->hasMany(Shipment::class, 'parent_shipment_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(ShipmentInvoice::class);
    }
}
