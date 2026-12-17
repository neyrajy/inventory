<?php

namespace App\Models\SmartStock;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'smartstock_suppliers';

    protected $fillable = [
        'organization_id', 'school_id', 'name', 'contact_person',
        'email', 'phone', 'address', 'tax_number', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
