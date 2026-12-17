<?php

namespace App\Models\SmartStock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $table = 'smartstock_movements';

    protected $fillable = [
        'organization_id', 'school_id', 'item_id', 'store_id', 'supplier_id',
        'movement_type', 'direction', 'quantity', 'unit_cost', 'reference',
        'reason', 'occurred_at', 'created_by',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'occurred_at' => 'datetime',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}
