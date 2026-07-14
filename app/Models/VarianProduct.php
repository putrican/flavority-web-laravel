<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianProduct extends Model
{
    protected $fillable = [
        'product_id',
        'variant_name', // Harus ada ini
        'price',        // Harus ada ini
        'is_active',    // Harus ada ini
    ];
}
