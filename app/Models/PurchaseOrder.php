<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'order_no',
        'po_no',
        'vendor_id',
        'order_date',
        'expected_delivery_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
    ];

    // Vendor associated with the PO
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    // Items ordered in the PO
    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    // Goods receipts associated with the PO
    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class);
    }
}
