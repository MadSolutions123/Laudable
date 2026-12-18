<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'item_code',
        'description',
        'unit',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
public function inventoryMovements()
{
    return $this->hasMany(InventoryMovement::class);
}
}
