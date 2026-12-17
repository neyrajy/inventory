<?php

namespace App\Models\SmartStock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'smartstock_categories';

    protected $fillable = ['organization_id', 'school_id', 'name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'category_id');
    }
}
