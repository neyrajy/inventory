<?php

namespace App\Models\SmartStock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    protected $table = 'smartstock_assets';

    protected $fillable = [
        'organization_id', 'school_id', 'category_id', 'store_id',
        'asset_code', 'name', 'description', 'serial_number',
        'purchase_date', 'purchase_cost', 'condition_status',
        'assigned_to', 'status',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_cost' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}
