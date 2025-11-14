<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $primaryKey = 'purchase_id';

    protected $fillable = [
        'product_id',
        'purchase_date',
        'purchase_qty',
        'purchase_total',
    ];

    /**
     * Get the product associated with the purchase.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}