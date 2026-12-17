<?php

namespace App\Models\SmartStock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $table = 'smartstock_stores';

    protected $fillable = [
        'organization_id', 'school_id', 'name', 'code', 'location',
        'store_type', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'store_id');
    }
}
