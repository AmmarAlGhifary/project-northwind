<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    public $timestamps = false; // Your table has no created_at/updated_at

    protected $fillable = [
        'product_code',
        'product_name',
        'description',
        'standard_cost',        // Buy Price
        'list_price',           // Sell Price
        'reorder_level',
        'target_level',
        'quantity_per_unit',    // e.g. "12 bottles"
        'discontinued',         // 0 or 1
        'minimum_reorder_quantity',
        'category'              // e.g. "Beverages"
    ];
}
